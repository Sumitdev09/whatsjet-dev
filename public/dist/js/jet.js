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
  const desktop = window.matchMedia('(min-width: 768px)');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const isExpanded = () => document.body.classList.contains('wj-pinned');
  let layoutTimer;

  function fitWorkspace() {
    clearTimeout(layoutTimer);
    const $ = window.jQuery;
    if ($?.fn.dataTable) {
      document.querySelectorAll('.main-content table.dataTable').forEach(table => {
        if (!table.offsetWidth || !$.fn.dataTable.isDataTable(table)) return;
        const api = $(table).DataTable();
        api.columns.adjust();
        api.responsive?.recalc?.();
      });
    }
    // Existing chart and flow canvases listen for resize rather than container changes.
    window.dispatchEvent(new Event('resize'));
  }
  function pinRail(open, remember = true) {
    document.body.classList.toggle('wj-pinned', open);
    pin.setAttribute('aria-expanded', String(open));
    pin.querySelector('use')?.setAttribute('href', open ? '#j-panel-left-close' : '#j-panel-left-open');
    if (!remember) return;
    try {
      if (localStorage.getItem('wj:prefs:v1') === 'allow') {
        localStorage.setItem('wj:expanded', open ? '1' : '0');
      }
    } catch {}
    clearTimeout(layoutTimer);
    layoutTimer = setTimeout(fitWorkspace, reduced.matches ? 0 : 330);
  }
  let saved = false;
  try {
    if (localStorage.getItem('wj:prefs:v1') === 'allow') {
      saved = localStorage.getItem('wj:expanded') === '1';
    } else {
      localStorage.removeItem('wj:expanded');
    }
  } catch {}
  pinRail(saved, false);
  requestAnimationFrame(() => document.body.classList.add('wj-rail-ready'));
  pin.onclick = () => pinRail(!isExpanded());
  rail.addEventListener('click', event => {
    if (!desktop.matches || isExpanded()) return;
    const trigger = event.target.closest('.navbar-nav a[data-toggle="collapse"]');
    if (!trigger) return;
    // A remembered sub-menu may already be open inside the collapsed rail.
    if (trigger.nextElementSibling?.classList.contains('show')) {
      event.preventDefault();
      event.stopPropagation();
    }
    pinRail(true);
  }, true);
  document.addEventListener('keydown', event => {
    if (!desktop.matches || !isExpanded() || event.key !== 'Escape' || directory.open) return;
    if (!rail.contains(event.target) && !pin.contains(event.target)) return;
    pinRail(false);
    pin.focus();
  });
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

// Keep the dock clear of the keyboard. Let Bootstrap own menu visibility.
(() => {
  const dock = document.getElementById('wjPhoneDock');
  const menu = document.getElementById('sidenav-collapse-main');
  if (!dock || !menu) return;
  const phone = window.matchMedia('(max-width: 767.98px)');
  const viewport = window.visualViewport;
  function syncKeyboard() {
    const editing = document.activeElement?.matches('textarea,input:not([type=checkbox],[type=radio],[type=button],[type=submit]),[contenteditable=true]');
    const obscured = viewport && window.innerHeight - viewport.height > 130;
    document.body.classList.toggle('wj-keyboard', phone.matches && !!editing && (!viewport || obscured || window.innerHeight < 540));
  }
  document.addEventListener('focusin', syncKeyboard);
  document.addEventListener('focusout', () => requestAnimationFrame(syncKeyboard));
  viewport?.addEventListener('resize', syncKeyboard);
  window.addEventListener('resize', syncKeyboard);
  window.addEventListener('pageshow', syncKeyboard);

  const more = document.getElementById('wjPhoneMore');
  const close = () => {
    if (window.jQuery?.fn.collapse) window.jQuery(menu).collapse('hide');
    else menu.querySelector('button[data-toggle=collapse]')?.click();
  };
  document.addEventListener('click', event => {
    if (!phone.matches || !menu.classList.contains('show')) return;
    if (event.target.closest('#wjPhoneMore, [data-target="#sidenav-collapse-main"]')) return;
    if (!menu.contains(event.target) || event.target.closest('[data-toggle=modal]')) close();
  });
  document.addEventListener('keydown', event => {
    if (phone.matches && event.key === 'Escape' && menu.classList.contains('show')) {
      close();
      more?.focus();
    }
  });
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
