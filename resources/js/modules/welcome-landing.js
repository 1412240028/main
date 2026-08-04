/**
 * SIABSEN Landing Page JavaScript (welcome.blade.php)
 * Manages token rotation animation, live roster grid, and scroll reveal
 */

// ---- Rotating session token ----
const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
function randToken(){
  let t = "";
  for(let i=0;i<12;i++) t += chars[Math.floor(Math.random()*chars.length)];
  return t;
}

function initTokenRotation() {
  const tokenEl = document.getElementById('tokenCode');
  const barEl = document.getElementById('tokenBar');
  if (!tokenEl || !barEl) return;

  function rotateToken(){
    tokenEl.textContent = randToken();
    barEl.style.animation = 'none';
    void barEl.offsetWidth;
    barEl.style.animation = 'tick 4s linear infinite';
  }
  setInterval(rotateToken, 4000);
}

// ---- Live roster grid ----
function initRosterGrid() {
  const TOTAL = 40;
  const rosterEl = document.getElementById('roster');
  if (!rosterEl) return;

  const seats = [];
  for(let i=0;i<TOTAL;i++){
    const d = document.createElement('div');
    d.className = 'seat';
    rosterEl.appendChild(d);
    seats.push(d);
  }

  // pra-tentukan komposisi akhir: mayoritas hadir, sedikit izin/sakit/alpa
  const finalStatus = [];
  for(let i=0;i<31;i++) finalStatus.push('hadir');
  for(let i=0;i<3;i++) finalStatus.push('terlambat');
  for(let i=0;i<2;i++) finalStatus.push('izin');
  for(let i=0;i<1;i++) finalStatus.push('sakit');
  for(let i=0;i<3;i++) finalStatus.push('alpa');

  // shuffle
  for(let i=finalStatus.length-1;i>0;i--){
    const j = Math.floor(Math.random()*(i+1));
    [finalStatus[i],finalStatus[j]] = [finalStatus[j],finalStatus[i]];
  }
  const order = [...Array(TOTAL).keys()];
  for(let i=order.length-1;i>0;i--){
    const j = Math.floor(Math.random()*(i+1));
    [order[i],order[j]] = [order[j],order[i]];
  }

  const hadirCountEl = document.getElementById('hadirCount');
  const pctLabelEl = document.getElementById('pctLabel');
  let filled = 0, hadirTotal = 0;

  function fillNext(){
    if(filled >= TOTAL){
      setTimeout(resetRoster, 3800);
      return;
    }
    const idx = order[filled];
    const status = finalStatus[filled];
    seats[idx].classList.add(status, 'pop');
    setTimeout(()=> seats[idx].classList.remove('pop'), 260);
    if(status === 'hadir' || status === 'terlambat') hadirTotal++;
    filled++;
    if (hadirCountEl) hadirCountEl.textContent = hadirTotal;
    if (pctLabelEl) pctLabelEl.textContent = Math.round((filled/TOTAL)*100) + '% terisi';
    setTimeout(fillNext, 140);
  }

  function resetRoster(){
    seats.forEach(s => s.className = 'seat');
    filled = 0; hadirTotal = 0;
    if (hadirCountEl) hadirCountEl.textContent = '0';
    if (pctLabelEl) pctLabelEl.textContent = '0%';
    setTimeout(fillNext, 900);
  }

  if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    fillNext();
  } else {
    seats.forEach((s,i)=> s.classList.add(finalStatus[i] || 'hadir'));
    if (hadirCountEl) hadirCountEl.textContent = '34';
    if (pctLabelEl) pctLabelEl.textContent = '100%';
  }
}

// ---- Reveal on scroll ----
function initScrollReveal() {
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length === 0) return;

  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('in'); });
  }, {threshold:.15});
  revealEls.forEach(el=> io.observe(el));
}

// ---- Init all on DOMContentLoaded ----
document.addEventListener('DOMContentLoaded', () => {
  initTokenRotation();
  initRosterGrid();
  initScrollReveal();
});
