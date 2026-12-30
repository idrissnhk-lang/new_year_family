<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonne année 2027</title>
<style>
:root{color-scheme:light;--bg:#eef2ff;--panel:#ffffff;--text:#17204a;--kw:#9b1fa8;--num:#b25000;--str:#08775a;--fx:#2451d6}
@media (prefers-color-scheme:dark){:root{color-scheme:dark;--bg:#0c1030;--panel:#161c45;--text:#e8ecff;--kw:#f07cf5;--num:#ffc15e;--str:#5ff0bd;--fx:#6fa8ff}}
*{margin:0;padding:0;box-sizing:border-box}
html,body{height:100%;overflow:hidden;background:var(--bg);color:var(--text);font-family:ui-monospace,Menlo,Consolas,monospace}
canvas{position:fixed;inset:0;width:100%;height:100%;touch-action:manipulation}
#editeur{position:fixed;left:50%;bottom:16px;transform:translateX(-50%);width:min(94vw,460px);background:var(--panel);border:1px solid var(--fx);border-radius:10px;padding:14px;font-size:clamp(12px,3.4vw,15px);line-height:1.6}
pre{font:inherit;white-space:pre-wrap;min-height:11.2em}
.k{color:var(--kw)}.n{color:var(--num)}.s{color:var(--str)}
#signature{position:fixed;top:14px;left:0;right:0;text-align:center;font-weight:bold;pointer-events:none;padding:0 12px}
button{font:inherit;background:none;color:var(--text);border:1px solid var(--fx);border-radius:6px;padding:6px 14px;cursor:pointer;margin-top:8px}
#relancer.invite{animation:halo 1.8s ease-out infinite}
#relancer.invite::after{content:" _";animation:curseur 1s steps(1) infinite}
@keyframes halo{from{box-shadow:0 0 0 0 var(--fx)}to{box-shadow:0 0 0 12px transparent}}
@keyframes curseur{50%{opacity:0}}
@media (prefers-reduced-motion:reduce){#relancer.invite,#relancer.invite::after{animation:none}#relancer.invite{border-width:2px}}
</style>
</head>
<body>
<canvas id="c" aria-label="Feux d'artifice de code"></canvas>
<div id="signature">De la part de Nathaniel Ihk</div>
<div id="editeur">
  <pre id="code" aria-live="off"></pre>
  <button id="relancer">Animation suivante</button>
</div>
<script>
const cv=document.getElementById('c'),x=cv.getContext('2d'),code=document.getElementById('code'),bouton=document.getElementById('relancer');
const calme=matchMedia('(prefers-reduced-motion: reduce)').matches;
let W,H,pluie=[],parts=[],chiffres=[],fete=false,run=0;
const css=n=>getComputedStyle(document.documentElement).getPropertyValue(n).trim();

// Les 5 programmes affichés, un par animation
const scenes=[
 ['annee = 2026','while not minuit():','    attendre()','annee += 1','print(f"Bonne année {annee} !")','>>> Bonne année 2027 ! 🎉'],
 ['$ ./matrix.sh','Connexion à la matrice...','Décodage des bits...','Signal trouvé','Affichage en cours','>>> Bienvenue en 2027'],
 ['$ npm install annee@2027','Téléchargement du bonheur...','Ajout de la santé...','Ajout de la réussite...','0 bug trouvé','>>> Installation réussie ✅'],
 ['git checkout -b 2027','git add joie sante succes','git commit -m "nouveau départ"','git push origin futur','Déploiement...','>>> En route vers 2027 🚀'],
 ['class Serpent:','    def manger(self, pixel):','        self.longueur += 1','jeu = Serpent()','jeu.lancer()','>>> Niveau 2027 débloqué 🐍']
];
let scene=0,age=0;
function taille(){
  const d=devicePixelRatio||1;W=innerWidth;H=innerHeight;
  cv.width=W*d;cv.height=H*d;x.setTransform(d,0,0,d,0,0);
  pluie=Array.from({length:Math.ceil(W/22)},()=>Math.random()*H);
  cibles();preparer();
}
// Les points du grand 2027 et du message
function cibles(){
  const o=document.createElement('canvas');o.width=W;o.height=H;
  const g=o.getContext('2d');g.textAlign='center';
  const haut=Math.max(150,H-document.getElementById('editeur').offsetHeight-30);
  const t=Math.min(W*.34,haut*.5,220);
  g.font=`900 ${t}px monospace`;g.fillText('2027',W/2,haut*.55);
  g.font=`900 ${Math.min(W*.1,56)}px monospace`;g.fillText('Bonne année !',W/2,haut*.55+Math.min(W*.14,80));
  const px=g.getImageData(0,0,W,H).data,pas=W<600?6:8;
  chiffres=[];
  for(let j=0;j<H;j+=pas)for(let i=0;i<W;i+=pas)
    if(px[(j*W+i)*4+3]>128)chiffres.push({tx:i,ty:j,x:Math.random()*W,y:Math.random()*H,c:Math.random()<.5?'0':'1'});
}
function feu(px,py){
  const col=css(['--kw','--num','--str','--fx'][Math.random()*4|0]);
  const sym=['{ }','</>',';','0','1','#','( )','=='];
  for(let i=0;i<46;i++){
    const a=i/46*6.283,v=1+Math.random()*4;
    parts.push({x:px,y:py,vx:Math.cos(a)*v,vy:Math.sin(a)*v,vie:1,col,s:sym[Math.random()*sym.length|0]});
  }
}
const pause=ms=>new Promise(r=>setTimeout(r,ms));
async function programme(){
  const moi=++run;fete=false;bouton.classList.remove('invite');parts=[];age=0;code.textContent='';
  bouton.textContent=`Animation suivante (${scene+1}/${scenes.length})`;
  x.globalAlpha=1;x.fillStyle=css('--bg');x.fillRect(0,0,W,H);
  preparer();
  const lignes=scenes[scene];
  for(let i=0;i<lignes.length;i++){
    const el=document.createElement('span');
    el.className=i===lignes.length-1?'s':i===0?'k':'';
    code.append(el,'\n');
    for(const ch of lignes[i]){
      if(moi!==run)return;
      el.textContent+=ch;if(!calme)await pause(28);
    }
  }
  if(moi!==run)return;
  fete=true;
  await pause(scene===2?5500:3000);
  if(moi===run)bouton.classList.add('invite');
}
function preparer(){
  chiffres.forEach((p,i)=>{
    p.x=Math.random()*W;p.y=Math.random()*H;
    if(scene===1){p.x=p.tx;p.y=-Math.random()*H}
  });
  if(scene===4)chiffres.sort((a,b)=>a.ty-b.ty||((a.ty/8|0)%2?b.tx-a.tx:a.tx-b.tx));
  else chiffres.sort((a,b)=>a.tx-b.tx);
}
function ecrire(txt,px,py,col){x.fillStyle=col;x.fillText(txt,px,py)}
function dessiner(){
  const texte=css('--text'),vert=css('--str'),n=chiffres.length;
  x.font=`bold ${W<600?8:10}px monospace`;x.globalAlpha=1;
  const binaire=(p,col)=>{if(Math.random()<.005)p.c=p.c==='0'?'1':'0';ecrire(p.c,p.x,p.y,col)};
  const vers=k=>chiffres.forEach(p=>{p.x+=(p.tx-p.x)*(calme?1:k);p.y+=(p.ty-p.y)*(calme?1:k)});
  if(scene===0){ // Fusion et feux d'artifice
    vers(.07);chiffres.forEach(p=>binaire(p,texte));
    if(!calme&&age%40===0)feu(Math.random()*W,Math.random()*H*.5);
  }else if(scene===1){ // Pluie Matrix
    chiffres.forEach((p,i)=>{p.y=calme?p.ty:Math.min(p.ty,p.y+5+i%5);binaire(p,p.y<p.ty?vert:texte)});
  }else if(scene===2){ // Barre de chargement sous 2027, puis 2027
    const q=calme?1:Math.min(1,age/240),l=Math.min(W*.7,400);
    const y=chiffres.reduce((m,p)=>Math.max(m,p.ty),0)+24;
    x.strokeStyle=texte;x.strokeRect((W-l)/2,y,l,12);
    x.fillStyle=vert;x.fillRect((W-l)/2,y,l*q,12);
    ecrire(`${q*100|0} %`,W/2,y+28,texte);
    if(q===1){ // 2027 n'apparaît qu'à 100 %
      vers(.07);chiffres.forEach(p=>binaire(p,texte));
      if(!calme&&age%3===0)parts.push({x:Math.random()*W,y:0,vx:Math.random()*2-1,vy:1,vie:1,s:'■',col:css(['--kw','--num','--str','--fx'][Math.random()*4|0])});
    }
  }else if(scene===3){ // Tunnel vers le futur
    if(!calme)for(let i=0;i<3;i++){
      const a=Math.random()*6.283;
      parts.push({x:W/2,y:H*.35,vx:Math.cos(a)*6,vy:Math.sin(a)*6,vie:1,s:['<',' >','/','*','0','1'][Math.random()*6|0],col:css('--fx')});
    }
    const z=calme?1:1-Math.pow(1-Math.min(1,age/150),3);
    chiffres.forEach(p=>{p.x=W/2+(p.tx-W/2)*z;p.y=H*.35+(p.ty-H*.35)*z;binaire(p,texte)});
  }else{ // Serpent
    const v=Math.max(1,Math.ceil(n/360)),tete=calme?n:Math.min(n,age*v);
    vers(1);chiffres.slice(0,tete).forEach(p=>binaire(p,texte));
    if(tete<n){
      chiffres.slice(Math.max(0,tete-24),tete).forEach(p=>{x.fillStyle=vert;x.fillRect(p.x-4,p.y-7,8,8)});
      const fruit=chiffres[Math.min(n-1,tete+60)];
      x.fillStyle=css('--kw');x.fillRect(fruit.tx-5,fruit.ty-8,10,10);
    }else if(!calme&&age%50===0)feu(Math.random()*W,Math.random()*H*.5);
  }
}
let t=0;
function boucle(){
  t++;
  x.globalAlpha=calme?1:.28;x.fillStyle=css('--bg');x.fillRect(0,0,W,H);
  x.textAlign='center';
  if(!calme){
    x.globalAlpha=scene===1?.5:.15;x.fillStyle=css('--str');x.font='14px monospace';
    pluie.forEach((y,i)=>{x.fillText(Math.random()<.5?'0':'1',i*22+11,y);pluie[i]=y>H?0:y+3});
  }
  if(fete){age++;dessiner()}
  x.font='bold 13px monospace';
  parts=parts.filter(p=>p.vie>0);
  parts.forEach(p=>{
    p.x+=p.vx;p.y+=p.vy;
    if(scene!==3){p.vx*=.97;p.vy=p.vy*.97+.05}
    p.vie-=scene===2?.006:.012;
    x.globalAlpha=Math.max(p.vie,0);ecrire(p.s,p.x,p.y,p.col);
  });
  x.globalAlpha=1;
  requestAnimationFrame(boucle);
}
cv.addEventListener('pointerdown',e=>feu(e.clientX,e.clientY));
bouton.onclick=()=>{scene=(scene+1)%scenes.length;programme()};
addEventListener('resize',taille);
taille();programme();boucle();
</script>
</body>
</html>
