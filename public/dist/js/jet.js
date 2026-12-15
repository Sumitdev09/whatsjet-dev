(() => {
  'use strict';
  const menu = document.querySelector('#wjHamburger');
  const changeMenu = open => {
    menu.setAttribute('aria-expanded',String(open));
    document.getElementById('wjPublicMenu').classList.toggle('is-open',open);
  };
  if (menu) {
    menu.onclick = () => changeMenu(menu.getAttribute('aria-expanded') !== 'true');
    document.addEventListener('click',e=>{
      if (!e.target.closest('.wj-public-nav') || e.target.closest('.wj-menu a[href]:not([href="#"])')) changeMenu(false);
    });
    document.addEventListener('keydown',e=>{if(e.key === 'Escape') changeMenu(false);});
  }
  const demo = document.querySelector('.wj-preview');
  if (demo) {
    const all = s=>Array.from(demo.querySelectorAll(s));
    const list=all('.wj-thread'), filters=all('.wj-filter'), views=all('[data-chat]'), search=demo.querySelector('input[type=search]');
    let filter='All inbox';
    function select(id) {
      list.forEach(el=>el.setAttribute('aria-pressed',String(el.dataset.thread===id)));
      views.forEach(el=>el.hidden=el.dataset.chat!==id);
    }
    function update() {
      list.forEach(el=>{
        const type=filter==='All inbox'||(filter==='Unread' && el.querySelector('i'))||filter===el.dataset.tag;
        el.hidden=!type || !el.textContent.toLowerCase().includes(search.value.trim().toLowerCase());
      });
      const first=list.find(el=>!el.hidden);
      demo.querySelector('.wj-no-match').hidden=!!first;
      select(first?.dataset.thread);
    }
    list.forEach(el=>el.onclick=()=>{select(el.dataset.thread);demo.classList.add('show-chat');});
    filters.forEach(el=>el.onclick=()=>{
      filter=el.dataset.filter;
      filters.forEach(f=>f.setAttribute('aria-pressed',String(f===el)));
      search.value=''; update();
    });
    search.oninput=update;
    all('.wj-back').forEach(el=>el.onclick=()=>demo.classList.remove('show-chat'));
    all('.wj-reply').forEach(form=>form.addEventListener('submit',e=>{
      e.preventDefault();
      const feed=form.previousElementSibling, input=form.querySelector('input');
      if(!input.value.trim())return;
      const message=document.createElement('div');
      message.className='out'; message.textContent=input.value.trim();
      feed.append(message); input.value=''; feed.scrollTop=feed.scrollHeight;
    }));
  }
})();
document.querySelectorAll('.wj-reveal').forEach(toggle=>toggle.addEventListener('click',()=>{
  const field=document.getElementById(toggle.getAttribute('aria-controls'));
  const reveal=field.type==='password';
  field.type=reveal?'text':'password';
  toggle.setAttribute('aria-pressed',String(reveal));
  toggle.querySelector('use').setAttribute('href',reveal?'#j-eye-off':'#j-eye');
}));
(() => {
  const rail=document.getElementById('sidenav-main');
  const directory=document.getElementById('wjDirectory');
  if(!rail || !directory)return;
  const pin=document.getElementById('wjPin');
  function pinRail(open) {
    document.body.classList.toggle('wj-pinned',open);
    pin.setAttribute('aria-pressed',String(open));
  }
  try {pinRail(localStorage.getItem('wj:expanded')==='1');}catch{}
  pin.onclick=()=>{
    const expanded=pin.getAttribute('aria-pressed')!=='true';
    pinRail(expanded);
    try {localStorage.setItem('wj:expanded',expanded?'1':'0');}catch{}
  };
  const links=Array.from(rail.querySelectorAll('.navbar-nav a.nav-link'));
  const routes=[];
  for(const link of links){
    const label=link.textContent.trim().replace(/\s+/g,' ');
    if(!link.title && label)link.title=label;
    if(link.hash || !link.getAttribute('href') || link.origin!==location.origin || link.hasAttribute('data-toggle'))continue;
    if(link.pathname===location.pathname){
      link.classList.add('active');
      link.setAttribute('aria-current','page');
      const sub=link.closest('.lw-expandable-nav');
      if(sub){sub.classList.add('show');sub.previousElementSibling.setAttribute('aria-expanded','true');}
    }
    if(label) routes.push({label,url:link.href});
  }
  const input=directory.querySelector('input'),results=directory.querySelector('.wj-results');
  function render(){
    results.replaceChildren();
    const query=input.value.trim().toLowerCase();
    routes.filter(page=>page.label.toLowerCase().includes(query)).forEach(page=>{
      const link=document.createElement('a');
      link.href=page.url;
      link.textContent=page.label;
      results.append(link);
    });
    directory.querySelector('p').hidden=!!results.childElementCount;
  }
  input.oninput=render;
  directory.addEventListener('keydown',e=>{
    if(e.key==='Escape'){e.preventDefault();directory.close();}
  });
  input.onkeydown=e=>{
    if(e.key==='Enter' && results.firstElementChild){e.preventDefault();results.firstElementChild.click();}
    if(e.key==='ArrowDown')results.firstElementChild?.focus();
  };
  function openFinder(){
    if(directory.open)return;
    input.value='';render();directory.showModal();input.focus();
  }
  document.getElementById('wjFind').onclick=openFinder;
  directory.querySelector('button').onclick=()=>directory.close();
  directory.addEventListener('click',e=>{if(e.target===directory)directory.close();});
  document.addEventListener('keydown',e=>{
    if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'&&!document.querySelector('.modal.show')){
      e.preventDefault();openFinder();
    }
  });
})();
if (location.hash==='#addVendorModal' && document.querySelector('#addVendorModal')) {
  document.querySelector('[data-target="#addVendorModal"]')?.click();
}

// Decorate only rendered cells. Sorting, search and export still use the original data.
(() => {
  if (!document.body.classList.contains('lw-authenticated-page')) return;
  const selector = '.wj-records table[lwdatatable]';
  const fields = new Set(['status', 'user_status', 'stripe_status', 'formatted_status']);
  function tone(value) {
    switch (value.trim().toLowerCase()) {
      case 'approved': case 'active': case 'sent': case 'successful':
      case 'accepted': case 'received': case 'played':
      case 'completed': case 'read': case 'delivered': case 'paid': return 'good';
      case 'pending': case 'scheduled': case 'queued': case 'processing':
      case 'in progress': case 'in review': case 'trialing': return 'pending';
      case 'expired': case 'failed': case 'past due': case 'unpaid':
      case 'blocked': case 'rejected': case 'suspended': return 'alert';
      default: return 'quiet';
    }
  }
  function markStatus(cell) {
    if (!cell || !cell.textContent.trim()) return;
    if (cell.firstElementChild) {
      const span = cell.firstElementChild;
      if (cell.childElementCount === 1 && span.tagName === 'SPAN' && !span.attributes.length && !span.childElementCount) {
        span.className = 'wj-state wj-state-' + tone(span.textContent);
      }
      return;
    }
    const label = document.createElement('span');
    label.className = 'wj-state wj-state-' + tone(cell.textContent);
    label.textContent = cell.textContent.trim();
    cell.replaceChildren(label);
  }
  function refresh(table) {
    const panel = table.closest('.wj-records');
    const search = panel.querySelector('.dataTables_filter input');
    if (search && !search.placeholder && panel.dataset.wjSearch) {
      search.placeholder = panel.dataset.wjSearch;
      search.closest('label')?.classList.add('wj-search-field');
    }
    const columns = Array.from(table.tHead?.rows[0]?.cells || []);
    const states = columns.filter(th => fields.has(th.dataset.name) || th.dataset.template === '#messageStatusColumnTemplate');
    if (!states.length) return;
    for (const row of table.tBodies[0]?.rows || []) {
      if (row.classList.contains('child')) {
        row.querySelectorAll('li[data-dt-column]').forEach(item => {
          const column = columns[Number(item.dataset.dtColumn)];
          if (states.includes(column)) markStatus(item.querySelector('.dtr-data'));
        });
      } else if (row.cells.length === columns.length) {
        for (const th of states) markStatus(row.cells[th.cellIndex]);
      }
    }
  }
  function ready() {
    document.querySelectorAll(selector).forEach(refresh);
    if (window.jQuery) {
      window.jQuery(document).on('draw.dt.wj init.dt.wj responsive-display.dt.wj', selector, function () {
        refresh(this);
      });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, { once: true });
  else ready();
})();
