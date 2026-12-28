// Run with the release deploy folder. No credentials or network access needed.
import fs from 'node:fs'
import path from 'node:path'
import assert from 'node:assert/strict'
import vm from 'node:vm'
import {gunzipSync} from 'node:zlib'
const root=path.resolve(process.argv[2])
const read=file=>JSON.parse(fs.readFileSync(path.join(root,file)))
const sites=read('contracts.json').sites
const b=read('bundles.json')
const src=fs.readFileSync(new URL('./demo.mjs',import.meta.url),'utf8')
const scope={sites}
vm.runInNewContext(fs.readFileSync(path.join(root,'shared.mjs'),'utf8').split('\n').find(s=>s.startsWith('export const routeView=')).slice(7)+'\n'+src.slice(src.indexOf('function liveStreamsFromFeed'),src.indexOf('function decorate')),scope)
const stats={pages:0,players:0,policy:0}
const ids=new Set()
for(const [p,[i,a,n]] of Object.entries(b.entries)){
  if(p.startsWith('/assets/'))continue
  const fd=fs.openSync(path.join(root,'site','parts',b.parts[i]+'.bin'),'r')
  const bytes=Buffer.alloc(n)
  try{assert.equal(fs.readSync(fd,bytes,0,n,a),n)}finally{fs.closeSync(fd)}
  const html=gunzipSync(bytes).toString()
  const policy=html.match(/http-equiv="Content-Security-Policy" content="([^"]+)"/i)?.[1]
  assert(policy,p)
  const id=p.slice(1,4),updated=scope.liveMediaPolicy(policy,id,p)
  assert.equal(scope.liveMediaPolicy(updated,id,p),updated)
  const hasPlayer=/<video|data-stream|\.m3u8/.test(html)
  if(hasPlayer){
    ids.add(id)
    stats.players++
    for(const directive of ["media-src 'self' blob: https://pzhgifbkllliv.vcdn.cloud","connect-src 'self' https://pzhgifbkllliv.vcdn.cloud","worker-src 'self' blob:"])assert(updated.includes(directive),p)
  }
  if(updated!==policy)stats.policy++
  assert(!updated.includes('*'))
  for(const directive of policy.split(';').map(s=>s.trim()).filter(Boolean))assert(updated.includes(directive))
  stats.pages++
}
assert.equal(Object.keys(sites).length,339)
console.log({...stats,affectedThemes:ids.size})
