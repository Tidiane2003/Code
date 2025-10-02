// cart.js - helper (currently not required as code is inline in pages)
function getCart(){ return JSON.parse(localStorage.getItem('esmb_cart')||'[]'); }
function setCart(c){ localStorage.setItem('esmb_cart', JSON.stringify(c)); }
function clearCart(){ localStorage.removeItem('esmb_cart'); }
function addItem(product){ const cart=getCart(); const ex=cart.find(x=>x.id===product.id); if(ex) ex.qty++; else cart.push(product); setCart(cart); }
