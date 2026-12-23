export type PricingModel = 'SHEET_BASED'|'AREA_BASED'|'FIXED_DESIGN';
export type Material = {id:string;name:string;cost:number;markup:number;active:boolean};
export type Tier = {id:string;name:string;min:number;setup:number;rate:number;discount:number;active:boolean};
export type Addon = {id:string;name:string;cost:number;per:'piece'|'job'|'sqft';active:boolean};
export type Service = {id:string;name:string;pricingModel:PricingModel;active:boolean;waste:number;moq:number;materials:Material[];tiers:Tier[];addons:Addon[];
  group?:string; unitLabel?:string; dimensionUnit?:'ft'|'m';
  widthLabel?:string; heightLabel?:string; quantityLabel?:string;
  factors?:{label:string;initial:number}[]
};
export type Card = {version:number;tax:number;validDays:number;services:Service[]};
export type Selection = {service:string;quantity:number;size:string;width:number;height:number;material:string;double:boolean;addons:string[];factors?:number[]};
export type Quote = {base:number;extras:number;design:number;tax:number;total:number;unit:number;error?:string;nudge?:{quantity:number;unit:number;total:number};process:string;usage:string};
