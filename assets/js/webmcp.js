/* WebMCP: offers the site's tools to AI agents running in the visitor's browser.
   Information tools ask the read-only MCP endpoint. request_quote only fills in the form: the visitor checks and sends it. */
(() => {
  const context = navigator.modelContext || document.modelContext;
  const source = document.getElementById('stateart-agent-tools');
  if (!context || typeof context.registerTool !== 'function' || !source) return;

  const { endpoint, tools } = JSON.parse(source.textContent);
  const reply = (text, isError = false) => ({ content: [{ type: 'text', text }], isError });
  let nextId = 1;

  async function callServer(name, args) {
    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        credentials: 'omit',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json, text/event-stream' },
        body: JSON.stringify({ jsonrpc: '2.0', id: nextId++, method: 'tools/call', params: { name, arguments: args || {} } }),
      });
      const message = await response.json();
      return message.result || reply(message.error?.message || 'The request failed.', true);
    } catch (error) {
      return reply('Stateart could not be reached: ' + error.message, true);
    }
  }

  const QUOTE_FIELDS = {
    name: 'Full name',
    email: 'Email address',
    phone: 'Phone or WhatsApp number',
    city: 'Project city',
    message: 'What is needed, with size or quantity, budget and deadline (at least 15 characters)',
  };

  function fillQuote(args) {
    const dialog = document.getElementById('brief-dialog');
    const form = document.getElementById('brief-form');
    if (!dialog || !form) return reply('The quote form is not on this page.', true);
    for (const key of Object.keys(QUOTE_FIELDS)) {
      const field = form.querySelector('#' + key);
      if (field && typeof args[key] === 'string') {
        field.value = args[key];
        field.dispatchEvent(new Event('input', { bubbles: true }));
      }
    }
    const wanted = new Set(Array.isArray(args.services) ? args.services : []);
    form.querySelectorAll('input[name="service"]').forEach((box) => {
      if (wanted.has(box.value) && !box.checked) box.click();
    });
    if (!dialog.open) dialog.showModal();
    return reply('The quote form is open with these details. It has not been sent: the visitor must check it and press "Send request".');
  }

  const serviceNames = Array.from(document.querySelectorAll('#brief-form input[name="service"]'), (box) => box.value);
  const quoteTool = {
    name: 'request_quote',
    title: 'Prepare a quote request',
    description: 'Open the Stateart quote form with the given details filled in. The visitor reviews and sends it; this tool never sends anything.',
    inputSchema: {
      type: 'object',
      properties: {
        ...Object.fromEntries(Object.entries(QUOTE_FIELDS).map(([key, description]) => [key, { type: 'string', description }])),
        services: {
          type: 'array',
          description: 'Services needed.',
          items: serviceNames.length ? { type: 'string', enum: serviceNames } : { type: 'string' },
        },
      },
      additionalProperties: false,
    },
    annotations: { readOnlyHint: false },
    execute: async (args) => fillQuote(args || {}),
  };

  const all = [...tools.map((tool) => ({ ...tool, execute: (args) => callServer(tool.name, args) })), quoteTool];
  for (const tool of all) {
    const failed = (error) => console.warn('WebMCP tool not registered:', tool.name, error);
    try {
      Promise.resolve(context.registerTool(tool)).catch(failed);
    } catch (error) {
      failed(error);
    }
  }
})();
