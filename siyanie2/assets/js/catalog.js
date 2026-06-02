document.addEventListener('DOMContentLoaded', () => {
  const grid = document.getElementById('catalogGrid');
  const search = document.getElementById('catalogSearch');
  const sort = document.getElementById('catalogSort');
  const cards = () => Array.from(grid?.querySelectorAll('.catalog-card') || []);
  function apply(){
    const q=(search?.value||'').trim().toLowerCase();
    cards().forEach(c=>c.style.display=c.dataset.name.includes(q)?'':'none');
    const visible=cards().filter(c=>c.style.display!=='none');
    if(sort?.value==='price-asc') visible.sort((a,b)=>+a.dataset.price-+b.dataset.price);
    if(sort?.value==='price-desc') visible.sort((a,b)=>+b.dataset.price-+a.dataset.price);
    visible.forEach(c=>grid.appendChild(c));
  }
  search?.addEventListener('input',apply); sort?.addEventListener('change',apply);
  document.querySelectorAll('.cart-btn,.favorite-btn').forEach(btn=>btn.addEventListener('click',async()=>{
    const isFav=btn.classList.contains('favorite-btn');
    const url=isFav?'/api/favorites.php':'/api/cart.php';
    try{ const res=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({bag_id:btn.dataset.id})}); const data=await res.json(); if(data.error==='auth') location.href='/login.php'; else btn.textContent=isFav?'♥':'Добавлено'; }catch(e){location.href='/login.php'}
  }));
});
