"""Exercise the real pages inside a host column without relying on a public browser."""
import json, os, ssl, time, urllib.request, urllib.error

def until(check, reason):
    for i in range(160):
        try:
            if check(): return
        except (OSError, KeyError, TypeError, ValueError):
            pass
        time.sleep(.25)
    raise RuntimeError('Layout check timed out at '+reason)

def driver(url, obj=None):
    req = urllib.request.Request('http://127.0.0.1:9515'+url,
          data=json.dumps(obj).encode() if obj else None,
          headers={'Content-Type':'application/json'})
    with urllib.request.urlopen(req, timeout=50) as r:
        return json.load(r)['value']

def js(script,*values):
    return driver(session+'/execute/sync', {'script':script, 'args':values})

def check(path, login, widths):
    driver(session+'/url', {'url':'https://localhost/ui-check.html'})
    until(lambda: js("return !!document.querySelector('iframe')?.contentDocument?.getElementById('lwLoginEmail')"), 'login')
    js("""
    const d=document.querySelector('iframe').contentDocument;
    d.querySelector('#lwLoginEmail').value=arguments[0];
    d.querySelector('#lwLoginPassword').value=arguments[1];
    d.querySelector('#lwLoginForm button[type=submit]').click();
    """, login+'@example.test',os.environ['REVIEW_OWNER' if login=='admin' else 'REVIEW_TEAM'])
    until(lambda:js("const f=document.querySelector('iframe');return f.contentWindow.location.pathname===arguments[0] && !!f.contentDocument.getElementById('wjPhoneMore') && f.contentDocument.readyState==='complete'",path),login+' home')
    for width in widths:
        js("document.querySelector('iframe').width=arguments[0]", width)
        time.sleep(.42)
        dims=js("""
        const d=document.querySelector('iframe').contentDocument;
        const s=x=>d.querySelector(x),rect=x=>s(x).getBoundingClientRect();
        const total=rect('#navbar-main'),dock=s('#wjPhoneDock');
        const cards=[...d.querySelectorAll('.wj-overview .wj-total,.wj-vendor-stats .card-stats')].filter(c=>c.offsetWidth);
        const main=rect('.main-content'), first=cards[0]?.getBoundingClientRect();
        const columns=cards.filter(c=>Math.abs(c.getBoundingClientRect().top-first.top)<2).length;
        const all=[...dock.children].map(el=>el.getBoundingClientRect());
        const clash=all.some((r,i)=>i>0 && r.left<all[i-1].right-1);
        const links=Array.from(dock.children).every(el=>el.getBoundingClientRect().height>=43);
        const hidden=s('#sidenav-main').offsetWidth===0;
        s('#wjPhoneMore').click();
        return [Math.round(total.width),Math.round(main.left), d.documentElement.scrollWidth-d.documentElement.clientWidth,
            dock.scrollWidth-dock.clientWidth,columns,clash,links,hidden];
        """)
        time.sleep(.2)
        menu=js("""
        const d=document.querySelector('iframe').contentDocument;
        const nav=d.getElementById('sidenav-main'),r=nav.getBoundingClientRect();
        const result= [r.width>200 && r.left>=0 && r.right<=d.documentElement.clientWidth+1,
          r.bottom<=d.documentElement.clientHeight+1,nav.querySelectorAll('a.nav-link').length];
        d.getElementById('wjMenuClose').click(); return result;
        """)
        print('FRAME',login,width,'bar,offset,overflow,tabs,cols,overlap,touch,closed',dims,'menu width,height,items',menu)
        if dims[2] or dims[3]:
            print('GUTTER',js("""const d=document.querySelector('iframe').contentDocument;return Array.from(d.body.querySelectorAll('*')).filter(el=>el.getBoundingClientRect().right>d.documentElement.clientWidth+.5).slice(0,6).map(el=>el.tagName+'.'+el.className.toString().slice(0,45))"""))
        assert dims[1]==0 and dims[2]==0 and dims[3]==0 and dims[4]==(2 if width<=1010 else 4)
        assert dims[5:]==[False,True,True] and menu[0] and menu[1] and menu[2]>3
    js("""const d=document.querySelector('iframe').contentDocument;
    d.getElementById('wjPhoneMore').click(); d.getElementById('wjPhoneSearch').click();""")
    assert js("return document.querySelector('iframe').contentDocument.getElementById('wjDirectory').open")
    print('PASS',login,'navigation, dashboard layout and mobile search')

def test_crm():
    import subprocess, concurrent.futures
    def sql(query):
        return subprocess.check_output(['runuser','-u','postgres','--','/usr/lib/postgresql/17/bin/psql','-X','-At','-d','postgres','-c','SET search_path=whatsjet; '+query],text=True).strip().splitlines()[-1]
    def frame(code):
        return js("const f=document.querySelector('iframe'), d=f.contentDocument;const el=id=>d.getElementById(id);"+code)
    frame("f.width=360; f.src='/vendor-console/crm-sync'")
    until(lambda:frame("return !!el('crGenerate') && d.readyState=='complete'"),'CRM page')
    assert frame("return d.documentElement.scrollWidth<=d.documentElement.clientWidth+1")
    endpoint=frame("return el('crUrl').value")
    assert endpoint.startswith('https://localhost/api/crm/v1/') and endpoint.endswith('/leads')
    assert frame("return el('crPrompt').value.includes(el('crUrl').value)")
    frame("f.contentWindow.confirm=()=>true; el('crGenerate').click()")
    until(lambda:frame("return el('crSecret').value.length===71"),'CRM key generation')
    token=frame("return el('crSecret').value")
    assert token not in frame("return el('crPrompt').value")
    assert sql("SELECT length(token_hash) FROM crm_bridges")=='64'
    print('PASS CRM settings on mobile, per-workspace prompt, hashed key')
    def send(obj,expected,status=None,key=None,uri=None):
        headers={'Accept':'application/json','Content-Type':'application/json','Authorization':'Bearer '+(key or token)}
        req=urllib.request.Request(uri or endpoint,data=json.dumps(obj).encode(),headers=headers)
        try:
            r=urllib.request.urlopen(req,timeout=16,context=ssl._create_unverified_context())
        except urllib.error.HTTPError as e:
            r=e
        assert r.status==expected, ('CRM HTTP expected, actual',expected,r.status)
        body=json.loads(r.read())
        assert token not in str(body)
        if status: assert body.get('status',body.get('error'))==status
    send({'test':True},401,key='wj_crm_'+'b'*64)
    send({'test':True},401,uri=endpoint.rsplit('/',2)[0]+'/00000000-0000-4000-8000-000000000000/leads')
    send({'test':True},200,'connected')
    a={'phone':'+12025550123','name':'Asha Rao','source':'meta','event_id':'meta:1'}
    send(dict(a,phone='2025550123'),422,'invalid_phone')
    send(dict(a,vendor_id=5),422)
    send(dict(a,source='bogus'),422)
    assert sql('SELECT count(*) FROM contacts')=='0'
    print('PASS authentication, dry run and rejected invalid input')
    send(a,201,'created')
    send(a,200,'duplicate')
    send(dict(a,phone='+12025550129'),409,'event_conflict')
    send(dict(a,event_id='site:2',name='Replacement',source='website'),200,'matched')
    assert sql("SELECT first_name,last_name,whatsapp_opt_out,disable_ai_bot,disable_reply_bot FROM contacts")=='Asha|Rao|1|1|1'
    assert sql("SELECT string_agg(title,',' ORDER BY title) FROM contact_labels JOIN labels ON labels._id=labels__id")=='Meta Lead Ads,New Contact,Website Form'
    assert sql("SELECT title FROM contact_groups JOIN group_contacts ON contact_groups._id=contact_groups__id")=='CRM Leads'
    print('PASS CRM contact, grouping, duplicate, conflict, source labels and preference preservation')
    def repeat(i):
        send(dict(a,event_id='crm:'+str(i),source='crm'),200,'matched')
    with concurrent.futures.ThreadPoolExecutor(max_workers=3) as pool:
        list(pool.map(repeat,range(4,7)))
    send({'phone':'+12025550126','event_id':'crm:7','source':'crm'},201,'created')
    send({'phone':'+12025550127','event_id':'crm:9','source':'website'},403,'contact_limit')
    assert sql('SELECT count(*) FROM contacts')=='2'
    print('PASS contact quota blocks a third number')
    send({'phone':'+12025550126','event_id':'crm:8','source':'crm','name':'Aman Shah'},200,'matched')
    assert sql("SELECT first_name FROM contacts WHERE wa_id='12025550126'")=='Aman'
    assert sql("SELECT count(*) FROM contact_groups WHERE title='CRM Leads'")=='1'
    assert sql('SELECT count(*) FROM group_contacts')=='2'
    assert sql('SELECT count(*) FROM contact_labels')=='6'
    assert sql("SELECT created_count,matched_count FROM crm_bridges")=='2|5'
    assert sql('SELECT count(*) FROM crm_receipts')=='7'
    print('PASS concurrent callbacks, counter accuracy, missing names and one group')
    # Simulate a pre-existing, manually created contact in the disposable test DB.
    sql("""INSERT INTO contacts (_uid,status,created_at,first_name,wa_id,vendors__id,whatsapp_opt_out,wa_blocked_at)
        SELECT gen_random_uuid(),1,now(),'Manual','12025550128',vendor_id,NULL,now() FROM crm_bridges RETURNING _id""")
    send(dict(a,phone='+12025550128',event_id='manual:1'),200,'matched')
    assert sql("""SELECT c.first_name,c.whatsapp_opt_out IS NULL,c.wa_blocked_at IS NOT NULL,l.title
        FROM contacts c JOIN contact_labels cl ON c._id=cl.contacts__id JOIN labels l ON l._id=cl.labels__id
        WHERE c.wa_id='12025550128'""")=='Manual|t|t|Meta Lead Ads'
    assert sql("SELECT count(*) FROM contact_labels")=='7'
    print('PASS manual record retains name, consent and block, gets only source tag')
    sql("""INSERT INTO vendors (_uid,status,created_at,type,title,slug) VALUES
        (gen_random_uuid(),1,now(),1,'Second Workspace','secondtest')""")
    other=sql("SELECT _uid FROM vendors WHERE slug='secondtest'")
    sql("""INSERT INTO crm_bridges (vendor_id,token_hash) SELECT _id,repeat('d',64) FROM vendors WHERE slug='secondtest'""")
    send(a,401,uri=endpoint.rsplit('/',2)[0]+'/'+other+'/leads')
    assert sql("SELECT count(*) FROM contacts JOIN vendors ON vendors._id=contacts.vendors__id WHERE vendors.slug='secondtest'")=='0'
    print('PASS valid key rejected by other workspace')
    frame("el('crGenerate').click()")
    until(lambda:frame("return !el('crGenerate').disabled") and frame("return el('crSecret').value")!=token,'rotation')
    send({'test':True},401)
    token=frame("return el('crSecret').value")
    send({'test':True},200,'connected')
    send(a,200,'duplicate')
    frame("el('crRevoke').click()")
    until(lambda:frame("return el('crState').dataset.on==='0'"),'revocation')
    send({'test':True},401)
    print('PASS rotation, receipts across rotation and revocation')
    frame("f.width=1440;f.src='/vendor-console/contacts/list'")
    until(lambda: frame("return !!d.querySelector('a[href$=\"/crm-sync\"]') && !!el('lwContactList')"),'contacts navigation')
    until(lambda:frame("return el('lwContactList').textContent.includes('Meta Lead Ads') && el('lwContactList').textContent.includes('New Contact')"),'contact labels display')
    print('PASS contacts navigation and labels in the rendered table')

until(lambda: driver('/status')['ready'], 'driver start')
def server():
    with urllib.request.urlopen('https://localhost/auth/login',context=ssl._create_unverified_context(),timeout=3) as response:
        return response.status==200
until(server, 'local web server')
for login,path in [('admin','/central-console'),('workspace','/vendor-console')]:
    caps={'browserName':'chrome','acceptInsecureCerts':True,'goog:chromeOptions':{
        'binary':'/usr/bin/chromium','args':['--headless','--disable-dev-shm-usage','--disable-background-networking','--no-sandbox','--disable-gpu','--window-size=1660,1150']}}
    session='/session/'+driver('/session',{'capabilities':{'alwaysMatch':caps}})['sessionId']
    try:
        check(path,login,[1440,1240,1120,1061,1024,960,921,768,680,430,390,360,320])
        if login=='workspace':
            try:
                test_crm()
            except Exception:
                import re
                lines=open('/tmp/qa-application.log',errors='replace').read().splitlines()
                for line in lines[-240:]:
                    if 'CRM lead transaction failed' in line: print(line[line.index('CRM lead transaction failed'):][:230])
                    elif '.ERROR:' in line: print('PHP error',re.findall(r"[a-zA-Z0-9]+(?:Exception|Error)|[A-Za-z]+.php:\d+|SQLSTATE\[[A-Z0-9]+\]",line)[:6])
                raise
    finally:
        urllib.request.urlopen(urllib.request.Request('http://127.0.0.1:9515'+session,method='DELETE')).close()
