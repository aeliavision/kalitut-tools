const assert = require('node:assert/strict');
const root = '../plugin/kalitut-tools/assets/';
const apt = require(root+'apt-core.js');
const cidr = require(root+'cidr-core.js');
const wifi = require(root+'wifi-ui.js');
assert.equal(apt.diagnose('', 'unknown').status,'empty');
assert.equal(apt.diagnose('Temporary failure resolving','deb822').matches[0].id,'dns');
assert.equal(apt.diagnose('NO_PUBKEY','legacy').matches[0].id,'signature');
assert.equal(cidr.calculate('192.168.1.42/24').network,'192.168.1.0');
assert.equal(cidr.calculate('192.168.1.42/24').usable,254);
assert.equal(cidr.calculate('10.0.0.0/31').usable,2);
assert.equal(cidr.calculate('10.0.0.1/32').usable,1);
assert.equal(cidr.calculate('0.0.0.0/0').addresses,4294967296);
assert.throws(()=>cidr.calculate('256.0.0.1/24'));
assert.equal(wifi.matches('ALFA MT7612U','dual','alfa mt7612u','dual'),true);
assert.equal(wifi.matches('ALFA MT7612U','dual','alfa','2.4'),false);
const pins=require(root+'pinout.json');
assert.deepEqual(pins.map(p=>p.pin),Array.from({length:40},(_,i)=>i+1));
const records=require(root+'wifi.json').records;
assert.equal(records.length,20);
assert.equal(new Set(records.map(r=>r.id)).size,20);
assert.ok(records.every(r=>r.hardware_test===null&&r.sources.length));
console.log('15 assertions passed');


for (const n of ['chmod','umask','base','cron','ufw','lab','hash']) require(root+n+'-core.js');
let checks=0;
function eq(a,b){assert.deepEqual(a,b);checks++;}
function rejects(f){assert.throws(f);checks++;}
for(let n=0;n<4096;n++) eq(KTChmod.parse(KTChmod.format(n)),n);
eq(KTChmod.format(0o4755),'rwsr-xr-x');
eq(KTChmod.format(0o1777),'rwxrwxrwt');
rejects(()=>KTChmod.parse('888'));
eq(KTUmask.calc('022').file,'644');
eq(KTUmask.calc('022').directory,'755');
eq(KTUmask.calc('u=rwx,g=rx,o=rx').mask,'022');
eq(KTUmask.calc('077').file,'600');
rejects(()=>KTUmask.calc('999'));
eq(KTBase.convert('FF',16)[10],'255');
eq(KTBase.convert('-101',2)[10],'-5');
eq(KTBase.convert('9007199254740993',10)[16],'20000000000001');
rejects(()=>KTBase.convert('102',2));
for(const s of ['*/5 * * * *','0 0 1 1 *','59 23 31 12 7']) eq(KTCron.validate(s),true);
for(const s of ['60 * * * *','*/0 * * * *','0 0 0 * *','0 0 * * 8']) eq(KTCron.validate(s),false);
const rule={action:'allow',direction:'in',protocol:'tcp',source:'any',destination:'any',iface:'',port:'443'};
eq(KTUfw.generate(rule),'sudo ufw allow in proto tcp from any to any port 443');
rejects(()=>KTUfw.generate({...rule,port:'65536'}));
rejects(()=>KTUfw.generate({...rule,source:'1.2.3.999'}));
rejects(()=>KTUfw.generate({...rule,iface:'eth0;id'}));
const host={ram:32,cpu:8,disk:500,reserve:4,diskReserve:50};
eq(KTLab.calculate(host,[{count:2,ram:4,cpu:2,disk:40}]),{count:2,ram:8,cpu:4,disk:80,ramLeft:20,diskLeft:370,cpuRatio:0.5});
rejects(()=>KTLab.calculate({...host,cpu:0},[]));
eq(KTHash.compare('a'.repeat(64),'A'.repeat(64),'SHA-256'),true);
eq(KTHash.compare('a'.repeat(64),'b'.repeat(64),'SHA-256'),false);
rejects(()=>KTHash.compare('a','a','SHA-256'));
console.log(checks+' additional assertions passed');


for(const n of ['ssh','piboot','subpractice','nginx','compose','wireshark']) require(root+n+'-core.js');
const beforeBatch2=checks;
eq(KTSsh.diagnose('Permission denied')[0].title,'Authentication rejected');
eq(KTSsh.diagnose('Connection refused')[0].title,'Connection refused');
eq(KTSsh.diagnose('unrecognized message'),[]);
eq(KTSsh.diagnose('REMOTE HOST IDENTIFICATION HAS CHANGED')[0].title,'Host identity verification failed');
eq(KTPiBoot.diagnose('5','media','nvme').length,4);
eq(KTPiBoot.diagnose('3','unknown','usb'),[]);
eq(KTPiBoot.diagnose('3','power','usb').length,3);
for(const level of ['beginner','intermediate','advanced']) {
 for(let i=0;i<30;i++){const q=KTSubnetPractice.question(level);eq(KTSubnetPractice.check(q,q.answer),true);eq(KTSubnetPractice.check(q,'invalid'),false);}
}
eq(KTSubnetPractice.check({kind:'prefix',answer:'24'},'/24'),true);
const web={host:'example.org',mode:'static',root:'/var/www/html',tls:false};
eq(KTNginx.generate(web).includes('try_files $uri $uri/ =404;'),true);
eq(KTNginx.generate({...web,mode:'proxy',upstream:'https://example.org:443'}).includes('proxy_ssl_verify on;'),true);
rejects(()=>KTNginx.generate({...web,host:'example.org;'}));
rejects(()=>KTNginx.generate({...web,mode:'proxy',upstream:'http://example.org:0'}));
const svc={name:'web',image:'nginx:alpine',restart:'no',ports:'8080:80',volumes:'',env:'',depends:''};
eq(KTCompose.generate([svc]).includes('"8080:80"'),true);
rejects(()=>KTCompose.generate([svc,svc]));
rejects(()=>KTCompose.generate([{...svc,ports:'65536:80'}]));
rejects(()=>KTCompose.generate([{...svc,depends:'db'},{...svc,name:'db',depends:'web'}]));
const filter={mode:'display',direction:'any',protocol:'tcp',ip:'192.168.1.1',port:'443',flag:'any'};
eq(KTWireshark.generate(filter),'tcp && ip.addr == 192.168.1.1 && tcp.port == 443');
eq(KTWireshark.generate({...filter,mode:'capture'}),'tcp and host 192.168.1.1 and port 443');
rejects(()=>KTWireshark.generate({...filter,mode:'capture',protocol:'dns'}));
rejects(()=>KTWireshark.generate({...filter,ip:'999.1.1.1'}));
console.log((checks-beforeBatch2)+' batch 2 assertions passed');
