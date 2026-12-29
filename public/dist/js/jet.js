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
  const more = document.getElementById('wjPhoneMore');
  const bar = document.getElementById('navbar-main');
  const close = document.getElementById('wjMenuClose');
  if (!more || !bar || !close) return;

  // Keep the panel inside the module's own width, even beside a host sidebar.
  function positionMenu() {
    if (rail.hidden) return;
    const area = bar.getBoundingClientRect();
    const anchor = more.getBoundingClientRect();
    const left = Math.max(0, area.left) + 8;
    const right = Math.min(document.documentElement.clientWidth, area.right) - 8;
    const top = Math.max(6, area.bottom + 6);
    const width = Math.max(0, right - left);
    const size = width < 480 ? width : Math.min(360, width);
    const edge = getComputedStyle(bar).direction === 'rtl' ? anchor.right - size : anchor.left;
    rail.style.setProperty('--menu-x', Math.max(left, Math.min(right - size, edge)) + 'px');
    rail.style.setProperty('--menu-top', top + 'px');
    rail.style.setProperty('--menu-w', size + 'px');
  }
  function dismissMenu(restore = false) {
    if (rail.hidden) return;
    rail.hidden = true;
    more.setAttribute('aria-expanded', 'false');
    if (restore) more.focus({preventScroll:true});
  }
  function toggleMenu() {
    if (!rail.hidden) return dismissMenu(true);
    rail.hidden = false;
    more.setAttribute('aria-expanded', 'true');
    positionMenu();
    close.focus({preventScroll:true});
  }
  more.addEventListener('click', toggleMenu);
  close.addEventListener('click', () => dismissMenu(true));
  document.addEventListener('click', event => {
    if (rail.hidden || more.contains(event.target)) return;
    if (!rail.contains(event.target) || event.target.closest('[data-toggle="modal"]')) dismissMenu();
  });
  document.addEventListener('focusin', event => {
    if (!rail.hidden && !rail.contains(event.target) && !more.contains(event.target)) dismissMenu();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !directory.open && !rail.hidden) {
      event.preventDefault();
      dismissMenu(true);
    }
  });
  window.addEventListener('pageshow', () => dismissMenu());
  window.addEventListener('resize', positionMenu, {passive:true});
  window.addEventListener('scroll', positionMenu, {passive:true});
  if ('ResizeObserver' in window) new ResizeObserver(positionMenu).observe(bar);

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
    dismissMenu(true);
    input.value='';render();directory.showModal();input.focus();
  }
  document.getElementById('wjFind').onclick=openFinder;
  const phoneSearch=document.getElementById('wjPhoneSearch');
  if (phoneSearch && document.getElementById('wjPhoneDock') && typeof directory.showModal === 'function') {
    phoneSearch.hidden=false;
    phoneSearch.addEventListener('click',openFinder);
  }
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
  function prepareSearch(table) {
    const panel = table.closest('.wj-records');
    const search = panel.querySelector('.dataTables_filter input');
    if (search && !search.placeholder && panel.dataset.wjSearch) {
      search.placeholder = panel.dataset.wjSearch;
      search.closest('label')?.classList.add('wj-search-field');
    }
  }
  // A second line carries hidden contact fields without changing sort or export values.
  function mobileContacts(table, columns) {
    if (table.id !== 'lwContactList' || !window.matchMedia('(max-width: 767.98px)').matches) return;
    const first = columns.find(th => th.dataset.name === 'first_name');
    if (!first) return;
    const hidden = columns.filter(th => ['last_name','phone_number'].includes(th.dataset.name) && getComputedStyle(th).display === 'none');
    for (const row of table.tBodies[0]?.rows || []) {
      if (row.cells.length !== columns.length || row.classList.contains('child')) continue;
      const cell = row.cells[first.cellIndex];
      cell.classList.add('wj-person');
      const note = hidden.map(th => row.cells[th.cellIndex].textContent.trim()).filter(Boolean).join(' · ');
      if (note) cell.dataset.wjNote = note;
      else delete cell.dataset.wjNote;
    }
  }
  function refresh(table) {
    prepareSearch(table);
    const columns = Array.from(table.tHead?.rows[0]?.cells || []);
    mobileContacts(table, columns);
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
  // Install before the initial draw so the search label does not jump when results arrive.
  if (window.jQuery) {
    window.jQuery(document).on('preInit.dt.wj', selector, function () { prepareSearch(this); });
  }
  function ready() {
    document.querySelectorAll(selector).forEach(refresh);
    if (window.jQuery) {
      window.jQuery(document).on('draw.dt.wj init.dt.wj responsive-display.dt.wj responsive-resize.dt.wj', selector, function () {
        refresh(this);
      });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, { once: true });
  else ready();
})();

// A successful login or logout returns a single server-rendered notice after redirect.
(() => {
  const notice = document.getElementById('wjAuthNotice');
  if (!notice) return;
  let timer;
  function pause() { clearTimeout(timer); }
  function dismiss() {
    pause();
    notice.classList.add('is-leaving');
    setTimeout(() => notice.remove(), 190);
  }
  function resume() {
    pause();
    if (!notice.matches(':hover, :focus-within, .is-leaving')) {
      timer = setTimeout(dismiss, 5000);
    }
  }
  notice.querySelector('button').addEventListener('click', dismiss);
  notice.addEventListener('mouseenter', pause);
  notice.addEventListener('mouseleave', resume);
  notice.addEventListener('focusin', pause);
  notice.addEventListener('focusout', () => requestAnimationFrame(resume));
  window.addEventListener('pagehide', () => { pause(); notice.remove(); }, { once: true });
  resume();
})();

// All examples remain readable if scripts are unavailable.
(() => {
  const picker = document.querySelector('.wj-case-select');
  if (!picker) return;
  const buttons = Array.from(picker.querySelectorAll('button[aria-controls]'));
  const panels = buttons.map(button => document.getElementById(button.getAttribute('aria-controls')));
  if (!buttons.length || panels.some(panel => !panel)) return;
  function choose(index) {
    buttons.forEach((button, i) => {
      button.setAttribute('aria-pressed', String(i === index));
      panels[i].hidden = i !== index;
    });
  }
  buttons.forEach((button, i) => button.addEventListener('click', () => choose(i)));
  choose(0);
  picker.hidden = false;
})();
