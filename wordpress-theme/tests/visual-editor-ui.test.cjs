// Dependency-free interaction checks. Browser QA still covers the real WordPress canvas.
const assert = require('node:assert/strict');
const fs = require('node:fs'), path = require('node:path'), vm = require('node:vm');
const program = fs.readFileSync(path.join(__dirname, '../inc/visual-editor/editor.js'), 'utf8');

function node(localName, attrs = {}, ...children) {
	const item = {
		localName, nodeType: 1, children, childNodes: children, id: attrs.id, type: attrs.type,
		attributes: Object.entries(attrs).map(([name, value]) => ({name, value})),
		dataset: Object.fromEntries(Object.entries(attrs).filter(([s]) => s.startsWith('data-')).map(([s, v]) => [s.slice(5), v])),
		classList: new Set((attrs.class || '').split(' ').filter(Boolean)),
		getAttribute: key => attrs[key] ?? null,
		matches(selector) {
			return selector.split(',').some(s => s === localName || (s.startsWith('[') && s.slice(1, -1) in attrs));
		},
		querySelectorAll(sel) {
			return children.flatMap(c => [...(c.matches(sel) ? [c] : []), ...c.querySelectorAll(sel)]);
		},
		querySelector(sel) {return this.querySelectorAll(sel)[0] || null;},
		closest(sel) {return this.matches(sel) ? this : this.parent?.closest(sel);}
	};
	item.classList.contains = cls => item.classList.has(cls);
	children.forEach(c => {c.parent = item;});
	return item;
}
const textNode = key => node('span', {'data-run': key});
const main = node('main', {},
	node('style'), node('script'),
	node('section', {class:'headline'}, node('h1', {}, textNode('title')),
		node('a', {'data-link':'gallery',href:'/original.webp'}, node('img', {'data-image':'photo','data-alt':'alt',srcset:'stale',onerror:'stale'})),
		node('details', {}, node('summary', {}, textNode('question')), node('p', {}, textNode('answer'))),
		node('form', {}, node('input',{type:'hidden'}), node('input',{type:'number'})), node('iframe'), node('script'),
		node('video', {'data-poster':'poster'}, node('source',{src:'movie.mp4'}))),
	node('div', {}, node('button', {}, textNode('label')), node('a', {'data-link':'service'}, node('img',{'data-image':'case'})))
);
const defaults = {title:'A & B', photo:'/original.webp', alt:'Original', gallery:'/original.webp',
	question:'Question', answer:'Original answer', poster:'/poster.webp', label:'Calculate', service:'/services/', case:'/case.webp'};
let currentId = 175, meta = {other:'unrelated',_stateart_editor_values:{seo_title:'Keep this'}};
const store = {getCurrentPostId:()=>currentId,getEditedPostAttribute:()=>meta};
const data = {useSelect: fn => fn(() => store), select: () => store, dispatch: () => ({editPost: patch => {meta = patch.meta;}})};
let registered, state = [], slot;
const names = keys => Object.fromEntries(keys.map(key => [key,key]));
const wp = {
	data, blocks:{registerBlockType:(_, definition)=>{registered = definition;}},
	element:{createElement:(tag, props, ...children)=>({tag, props, children}),Fragment:'Fragment',
		useState(initial) {const i=slot++;return [state[i] ?? initial, value => {state[i]=value;}];},
		useLayoutEffect:()=>{},useRef:()=>({current:null})},
	blockEditor:{...names(['RichText','MediaUpload','MediaUploadCheck','InspectorControls','BlockControls']),useBlockProps: props=>props},
	components:names(['PanelBody','TextControl','Button','Modal','ToolbarGroup','ToolbarButton']),
	richText:{create:({html})=>html,getTextContent:text=>text}
};
const window = {wp,saVisualEditor:{id:175,markup:'<main/>',defaults,block:{name:'stateart/visual-section'}}};
vm.runInNewContext(program,{window,URL,location:{origin:'https://example.test'},document:{createElement:()=>({content:{querySelector:()=>main}})}});
assert.equal(window.saVisualSections.length,2);
function render(part=0) {slot=0;return registered.edit({attributes:{part},isSelected:true});}
function find(tree, tag) {
	if(!tree?.tag)return [];
	return [...(tree.tag===tag?[tree]:[]),...tree.children.flatMap(child=>find(child,tag))];
}
let tree=render();
assert.equal(find(tree,'section')[0].props['data-sa-section'],0);
assert.equal(find(tree,'RichText')[0].props.value,'A &amp; B');
assert.equal(find(tree,'details')[0].props.open,true);
for(const tag of ['script','style','iframe','video','source','form'])assert.equal(find(tree,tag).length,0);
assert.equal(find(tree,'input').length,1);
assert.equal(find(tree,'input')[0].props.disabled,true);
const image=find(tree,'MediaUpload')[0];
const click=image.props.render({open:()=>{}});
assert.equal(click.props.onerror,undefined);
assert.equal(click.props.srcSet,undefined);
click.props.onClick({preventDefault(){}});
find(tree,'RichText')[2].props.onChange('اردو جواب');
const old=meta._stateart_editor_values;
image.props.onSelect({id:77,url:'/new.webp',alt:'New photo'});
assert.equal(old.photo,undefined);
assert.equal(meta.other,'unrelated');
const saved=meta._stateart_editor_values;
assert.equal(saved.answer,'اردو جواب');
assert.equal(saved.seo_title,'Keep this');
assert.equal(saved.photo,'https://example.test/new.webp');
assert.equal(saved.gallery,saved.photo);
assert.equal(saved.media_photo,'77');
assert.equal(saved.alt,'New photo');
find(render(),'Button').find(b=>b.children[0]==='Restore original image').props.onClick();
assert.equal(meta._stateart_editor_values.photo,undefined);
assert.equal(meta._stateart_editor_values.gallery,undefined);
assert.equal(meta._stateart_editor_values.answer,'اردو جواب');
state=[];tree=render(1);
find(tree,'MediaUpload')[0].props.onSelect({id:99,url:'/other.webp'});
assert.equal(meta._stateart_editor_values.service,undefined);
find(tree,'RichText')[0].props.onChange('New label');
assert.equal(meta._stateart_editor_values.label,'New label');
currentId=176;
find(tree,'RichText')[0].props.onChange('Do not cross records');
assert.equal(meta._stateart_editor_values.label,'New label');
console.log('PASS: section discovery, editable FAQ, static calculator, inert scripts and forms, media and lightbox, reset, immutable metadata, cross-page guard');
