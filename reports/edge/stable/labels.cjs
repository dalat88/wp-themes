const {chromium}=require(process.env.R+'/brand/generator/node_modules/playwright-core'),fs=require('node:fs'),assert=require('node:assert/strict')
const staging=process.argv[2]==='staging'
const base=staging?'https://theme-staging.frosty-snow-fc82.workers.dev':'https://demo.1gom.dev'
const opts=staging?{httpCredentials:{username:'review',password:JSON.parse(fs.readFileSync(process.env.C+'/owner-private/staging-access.json')).STAGING_ACCESS,origin:base}}:{}
;(async()=>{
const b=await chromium.launch({args:['--no-proxy-server','--mute-audio']})
try{await Promise.all([390,1440].map(async width=>{
 const p=await b.newPage({...opts,viewport:{width,height:900},isMobile:width===390})
 const errors=[];p.on('pageerror',e=>errors.push(e.message.slice(0,80)))
 for(const x of require('./snapshot.json').filter(x=>x.marks)){
  await p.goto(base+'/'+x.id+'/',{waitUntil:'domcontentloaded',timeout:40000})
  await p.locator('demo-toolbar #state').filter({hasText:'Không phải dữ liệu trực tiếp'}).waitFor({state:'attached'})
  const s=await p.evaluate(()=>({wide:document.documentElement.scrollWidth>innerWidth+1,n:document.querySelectorAll('[data-recorded-label]').length,visible:[...document.querySelectorAll('[data-recorded-label]')].filter(e=>e.getBoundingClientRect().height).length}))
  console.log(width,x.id,s,errors)
  assert.equal(s.n,x.marks);assert(!s.wide&&s.visible&&errors.length===0)
 }
}))}finally{await b.close()}
console.log('PASS UI')
})()
