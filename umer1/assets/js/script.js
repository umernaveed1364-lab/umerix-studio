/* UMERIX STUDIOS — Interactions */
window.addEventListener('load',()=>document.getElementById('loader').classList.add('hide'));

const navbar=document.getElementById('navbar'),hamburger=document.getElementById('hamburger'),navMenu=document.getElementById('navMenu');
window.addEventListener('scroll',()=>navbar.classList.toggle('scrolled',scrollY>50));
hamburger.addEventListener('click',()=>navMenu.classList.toggle('open'));
document.querySelectorAll('.nav-link').forEach(l=>l.addEventListener('click',()=>navMenu.classList.remove('open')));

const sections=document.querySelectorAll('section[id]');
window.addEventListener('scroll',()=>{let cur='';sections.forEach(s=>{if(scrollY>=s.offsetTop-120)cur=s.id});
  document.querySelectorAll('.nav-link').forEach(l=>l.classList.toggle('active',l.getAttribute('href')==='#'+cur));});

const titles=['Web Developer','Shopify Expert','WordPress Developer','UI/UX Designer','Hosting & Domain Specialist'];
let tIndex=0,cIndex=0,deleting=false;const typingEl=document.getElementById('typing');
function type(){const word=titles[tIndex];typingEl.textContent=word.substring(0,cIndex);
  if(!deleting&&cIndex<word.length){cIndex++;setTimeout(type,90);}
  else if(deleting&&cIndex>0){cIndex--;setTimeout(type,45);}
  else{if(!deleting){deleting=true;setTimeout(type,1500);}else{deleting=false;tIndex=(tIndex+1)%titles.length;setTimeout(type,300);}}}
if(typingEl)type();

const revealObserver=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting)x.target.classList.add('active')}),{threshold:.15});
document.querySelectorAll('.reveal').forEach(el=>revealObserver.observe(el));

const skillObserver=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting)x.target.querySelectorAll('.progress-bar').forEach(b=>b.style.width=b.dataset.percent+'%')}),{threshold:.4});
document.querySelectorAll('.skill-card').forEach(c=>skillObserver.observe(c));

const counterObserver=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){const el=x.target,target=+el.dataset.target;let count=0;const step=Math.ceil(target/50);const t=setInterval(()=>{count+=step;if(count>=target){count=target;clearInterval(t);}el.textContent=count;},30);counterObserver.unobserve(el);}}),{threshold:.5});
document.querySelectorAll('.counter').forEach(c=>counterObserver.observe(c));

const progress=document.getElementById('scrollProgress');
window.addEventListener('scroll',()=>{const h=document.documentElement;progress.style.width=(h.scrollTop/(h.scrollHeight-h.clientHeight)*100)+'%';});

const backTop=document.getElementById('backToTop');
window.addEventListener('scroll',()=>backTop.classList.toggle('show',scrollY>400));
backTop.addEventListener('click',()=>scrollTo({top:0,behavior:'smooth'}));

const canvas=document.getElementById('particles'),ctx=canvas.getContext('2d');let particles=[];
function resize(){canvas.width=innerWidth;canvas.height=innerHeight;}resize();addEventListener('resize',resize);
for(let i=0;i<70;i++)particles.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*2+.5,dx:(Math.random()-.5)*.4,dy:(Math.random()-.5)*.4});
function draw(){ctx.clearRect(0,0,canvas.width,canvas.height);
  particles.forEach(p=>{p.x+=p.dx;p.y+=p.dy;if(p.x<0||p.x>canvas.width)p.dx*=-1;if(p.y<0||p.y>canvas.height)p.dy*=-1;
    ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle='rgba(0,240,255,.5)';ctx.fill();});
  for(let a=0;a<particles.length;a++)for(let b=a+1;b<particles.length;b++){const d=Math.hypot(particles[a].x-particles[b].x,particles[a].y-particles[b].y);
    if(d<120){ctx.beginPath();ctx.moveTo(particles[a].x,particles[a].y);ctx.lineTo(particles[b].x,particles[b].y);ctx.strokeStyle=`rgba(168,85,247,${1-d/120})`;ctx.lineWidth=.4;ctx.stroke();}}
  requestAnimationFrame(draw);}draw();

function handleSubmit(e){e.preventDefault();alert('Thank you! Your message has been sent.');e.target.reset();return false;}