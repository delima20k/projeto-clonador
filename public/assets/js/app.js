(function(){
  const url = document.getElementById('src_url');
  const slug = document.getElementById('slug');
  const pname = document.getElementById('product_name');
  function slugify(s){
    return (s||'').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'')
      .replace(/[^a-z0-9]+/g,'-').replace(/(^-|-$)+/g,'');
  }
  function updateSlug(){
    if(!slug.value){
      const u = url.value || pname.value;
      try{
        const h = new URL(u).hostname.replace(/^www\./,'');
        slug.value = slugify(h);
      }catch(_){ slug.value = slugify(u); }
    }
  }
  url && url.addEventListener('input', updateSlug);
  pname && pname.addEventListener('input', updateSlug);
})();