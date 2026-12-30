<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonne année 2027 en famille</title>
<style>
:root{color-scheme:light;--ciel:#ffe9c7;--sol:#7fbf6a;--texte:#4a2352}
@media (prefers-color-scheme:dark){:root{color-scheme:dark;--ciel:#2b1c4d;--sol:#2f6b4f;--texte:#fff1d6}}
*{margin:0;padding:0;box-sizing:border-box}
html,body{height:100%;overflow:hidden;background:var(--ciel);font-family:"Trebuchet MS",system-ui,sans-serif}
canvas{position:fixed;inset:0;width:100%;height:100%;touch-action:manipulation}
button{position:fixed;left:50%;bottom:16px;transform:translateX(-50%);font:bold 16px inherit;background:#ffd60a;color:#2b0b1f;border:3px solid #fff;border-radius:30px;padding:12px 26px;cursor:pointer;white-space:nowrap}
</style>
</head>
<body>
<canvas id="c" aria-label="Une famille fête la nouvelle année 2027 sous les feux d'artifice. From the Kalimoudine family."></canvas>
<button id="fete">Encore la fête 🎉</button>
<script>
const c=document.getElementById('c'),x=c.getContext('2d');
const calme=matchMedia('(prefers-reduced-motion: reduce)').matches;
const couleurs=['#ff6b6b','#ffb627','#2ec4b6','#5b8def','#c65bcf'];
const hasard=a=>a[Math.random()*a.length|0];
const css=n=>getComputedStyle(document.documentElement).getPropertyValue(n).trim();
let W,H,t=0,parts=[];
function taille(){
  const d=devicePixelRatio||1;W=innerWidth;H=innerHeight;
  c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);
}
function feu(px,py){
  const col=hasard(couleurs),coeur=Math.random()<.35;
  for(let i=0;i<60;i++){
    const a=i/60*6.283;
    // un feu sur trois environ dessine un cœur
    const vx=coeur?16*Math.sin(a)**3/5:Math.cos(a)*3.5;
    const vy=coeur?-(13*Math.cos(a)-5*Math.cos(2*a)-2*Math.cos(3*a)-Math.cos(4*a))/5:Math.sin(a)*3.5;
    parts.push({x:px,y:py,vx,vy,vie:1,col});
  }
}
function rond(px,py,r,col){x.fillStyle=col;x.beginPath();x.arc(px,py,r,0,7);x.fill()}
function trait(a,b,d,e,col,l){x.strokeStyle=col;x.lineWidth=l;x.lineCap='round';x.beginPath();x.moveTo(a,b);x.lineTo(d,e);x.stroke()}
function personne(px,sol,h,col,peau,phase){
  const saut=calme?0:Math.abs(Math.sin(t*.07+phase))*h*.18,y=sol-saut;
  trait(px-h*.08,y,px,y-h*.3,col,h*.08);trait(px+h*.08,y,px,y-h*.3,col,h*.08);
  trait(px,y-h*.3,px,y-h*.6,col,h*.22);
  const bras=calme?0:Math.sin(t*.12+phase)*h*.08;
  trait(px,y-h*.58,px-h*.26,y-h*.76+bras,col,h*.07);trait(px,y-h*.58,px+h*.26,y-h*.76-bras,col,h*.07);
  rond(px,y-h*.82,h*.15,peau);
  x.strokeStyle='#3a1f1a';x.lineWidth=2;x.beginPath();x.arc(px,y-h*.81,h*.07,.3,2.84);x.stroke();
  rond(px-h*.05,y-h*.86,2,'#3a1f1a');rond(px+h*.05,y-h*.86,2,'#3a1f1a');
}
function ecrire(txt,y,taillePx,col){
  x.font=`bold ${taillePx}px "Trebuchet MS",sans-serif`;x.textAlign='center';x.fillStyle=col;x.fillText(txt,W/2,y,W-24);
}
const confettis=Array.from({length:130},()=>({x:Math.random(),y:Math.random(),v:1+Math.random()*2.5,a:Math.random()*6,col:hasard(couleurs)}));
// fond vif, rayons tournants, guirlande et confettis
function decor(){
  const d=x.createLinearGradient(0,0,0,H);
  d.addColorStop(0,'#3a0ca3');d.addColorStop(.55,'#d6246e');d.addColorStop(1,'#ff9e00');
  x.fillStyle=d;x.fillRect(0,0,W,H);
  const r=W+H,tour=calme?0:t*.004;
  x.fillStyle='rgba(255,255,255,.08)';
  for(let i=0;i<14;i++){
    const a=i*6.283/14+tour;
    x.beginPath();x.moveTo(W/2,H*.55);x.arc(W/2,H*.55,r,a,a+.22);x.fill();
  }
  const n=Math.ceil(W/34);
  for(let i=0;i<=n;i++){
    const px=i*W/n,py=12+Math.sin(i/n*6.283*2)**2*14;
    x.shadowBlur=14;x.shadowColor=couleurs[i%5];
    rond(px,py,(calme||(i+(t/20|0))%2)?7:4,couleurs[i%5]);
  }
  x.shadowBlur=0;
}
function pluieConfettis(){
  confettis.forEach(f=>{
    if(!calme){f.y+=f.v/H;f.a+=.1;if(f.y>1)f.y=0}
    x.save();x.translate(f.x*W+Math.sin(f.a)*14,f.y*H);x.rotate(f.a);
    x.fillStyle=f.col;x.fillRect(-4,-3,9,Math.abs(Math.cos(f.a))*7+1);x.restore();
  });
}
// titre multicolore dont les lettres sautillent
function titre(txt,y,px){
  x.font=`900 ${px}px "Trebuchet MS",sans-serif`;
  const total=x.measureText(txt).width,k=Math.min(1,(W-24)/total);
  x.save();x.translate(W/2,y);x.scale(k,k);x.textAlign='left';x.lineJoin='round';
  let pos=-total/2;
  [...txt].forEach((l,i)=>{
    const dy=calme?0:-Math.abs(Math.sin(t*.09-i*.4))*px*.3;
    x.lineWidth=px*.18;x.strokeStyle='#fff';x.strokeText(l,pos,dy);
    x.fillStyle=['#e5383b','#f77f00','#008f7a','#3a56d4','#9d27b0'][i%5];x.fillText(l,pos,dy);
    pos+=x.measureText(l).width;
  });
  x.restore();
}
function boucle(){
  t++;
  decor();
  const sol=H-90,h=Math.min(W*.24,H*.22,150),texte='#fff';
  // ballons
  for(let i=0;i<7;i++){
    const px=(i+.5)*W/7+Math.sin(t*.02+i)*12,py=calme?H*.45:H-((t*(.6+i%3*.25)+i*137)%(H+80))+40;
    trait(px,py+18,px-4,py+48,texte,1);rond(px,py,17,couleurs[i%5]);
  }
  x.fillStyle=css('--sol');x.beginPath();x.ellipse(W/2,H,W*.8,H-sol,0,0,7);x.fill();
  const e=h*.56;
  [[-2,1,'#5b8def','#8d5524'],[-1,.62,'#ffb627','#c68642'],[0,.48,'#2ec4b6','#e0ac69'],[1,.7,'#c65bcf','#8d5524'],[2,.95,'#ff6b6b','#c68642']]
    .forEach(([p,k,col,peau],i)=>personne(W/2+p*e,sol,h*k,col,peau,i*1.3));
  const g=Math.min(W*.14,72);
  titre('Bonne année',H*.16,g);titre('2027 !',H*.16+g*1.15,g*1.25);
  ecrire('Joie, santé et amour à toute la famille',H*.16+g*1.9,Math.max(14,g*.42),texte);
  ecrire('De la part de Nathaniel Ihk',H*.16+g*2.5,Math.max(13,g*.38),texte);
  if(!calme&&t%20===0)feu(W*(.15+Math.random()*.7),H*(.32+Math.random()*.2));
  parts=parts.filter(p=>p.vie>0);
  parts.forEach(p=>{
    p.x+=p.vx;p.y+=p.vy;p.vx*=.97;p.vy=p.vy*.97+.025;p.vie-=.013;
    x.globalAlpha=Math.max(0,p.vie);rond(p.x,p.y,3,p.col);
  });
  x.globalAlpha=1;
  pluieConfettis();
  requestAnimationFrame(boucle);
}
function celebrer(){for(let i=0;i<4;i++)feu(W*(.15+i*.23),H*(.3+i%2*.12))}
c.addEventListener('pointerdown',e=>feu(e.clientX,e.clientY));
document.getElementById('fete').onclick=celebrer;
addEventListener('resize',taille);
taille();celebrer();boucle();
</script>
</body>
</html>
