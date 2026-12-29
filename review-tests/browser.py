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
    finally:
        urllib.request.urlopen(urllib.request.Request('http://127.0.0.1:9515'+session,method='DELETE')).close()
