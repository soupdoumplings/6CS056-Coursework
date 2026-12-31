if (document.querySelector('main[data-images]') && document.querySelector('#art-grid')) {
    const main = document.querySelector('main[data-images]');
    const $ = (selector) => document.querySelector(selector);
    const imageBase = main.dataset.images;
    const scope = main.dataset.accountScope || 'guest';
    const storageKey = (kind) => scope === 'guest' ? `aurea:${kind}:v1` : `aurea:${scope}:${kind}:v1`;
    const embedded = window.AUREA_PREVIEW_IMAGES || {};
    const featured = [
        {id: 20684, title: 'Paris Street; Rainy Day', artist: 'Gustave Caillebotte', date: '1877', style: 'Impressionism', image: embedded.paris || imageBase + 'paris.webp'},
        {id: 16568, title: 'Water Lilies', artist: 'Claude Monet', date: '1906', style: 'Impressionism', image: embedded.lilies || imageBase + 'lilies.webp'},
        {id: 28560, title: 'The Bedroom', artist: 'Vincent van Gogh', date: '1889', style: 'Post-impressionism', image: embedded.bedroom || imageBase + 'bedroom.webp'},
    ];
    const defaults = {title: 'The quiet moments', wall: 'ivory', works: [featured[1], featured[0]]};
    const walls = ['ivory','olive','ink','clay'];
    const safeRead = (key, fallback) => {
        try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
    };
    const validImageUrl = (url) => {
        try {
            const parsed = new URL(url, window.location.href);
            return parsed.protocol === 'https:' && parsed.hostname === 'www.artic.edu';
        } catch { return false; }
    };
    const restoreWork = (item) => {
        const match = featured.find(art => art.id === item?.id);
        if (match) return match;
        if (Number.isInteger(item?.id) && typeof item.title === 'string' && validImageUrl(item.image)) {
            return {id:item.id,title:item.title,artist:String(item.artist || ''),date:String(item.date || ''),style:String(item.style || ''),image:item.image};
        }
        return null;
    };
    const restoreList = (list) => Array.isArray(list) ? list.map(restoreWork).filter(Boolean) : [];
    const persistable = (list) => list.map(art => featured.some(f=>f.id===art.id) ? {id:art.id} : art);
    const rawDraft = safeRead(storageKey('draft'), null);
    let draft = rawDraft && typeof rawDraft.title === 'string' && Array.isArray(rawDraft.works)
        ? {title:rawDraft.title.slice(0,80),wall:walls.includes(rawDraft.wall)?rawDraft.wall:'ivory',works:restoreList(rawDraft.works).slice(0,6)}
        : {title:defaults.title,wall:defaults.wall,works:[...defaults.works]};
    let saved = restoreList(safeRead(storageKey('saved'), []));
    let results = featured;
    let activeFilter = 'all';
    let searchTimer;
    let controller;
    let requestNumber = 0;
    let activeSource = 'Featured works';
    const grid = $('#art-grid');
    const status = $('#archive-status');

    function saveCollection() {
        try { localStorage.setItem(storageKey('saved'), JSON.stringify(persistable(saved))); }
        catch { status.textContent = 'Collection updated for this session; storage is unavailable.'; }
    }
    function saveDraft() {
        try {
            localStorage.setItem(storageKey('draft'), JSON.stringify({...draft,works:persistable(draft.works)}));
            $('#draft-status').textContent = 'Draft saved on this device.';
        } catch { $('#draft-status').textContent = 'Draft is available for this session only.'; }
    }
    function matches(art, q) {
        return [art.title,art.artist,art.date,art.style].join(' ').toLowerCase().includes(q.toLowerCase());
    }
    function renderArchive() {
        const q = $('#search').value.trim();
        const list = (activeFilter === 'saved' ? saved.filter(a=>matches(a,q)) : results)
            .filter(art => activeFilter==='all' || activeFilter==='saved' || (
                activeFilter==='post-impressionism' ? art.style.toLowerCase().includes('post-impression') :
                art.style.toLowerCase().includes('impression') && !art.style.toLowerCase().includes('post-impression')
            ));
        grid.replaceChildren();
        $('#collection-count').textContent = saved.length;
        status.textContent = (activeFilter==='saved' ? 'Your saved collection' : activeSource) + ' · ' + list.length + (list.length === 1?' work':' works');
        if (!list.length) {
            const empty = document.createElement('p'); empty.className='empty'; empty.textContent='No artworks found. Try another search or filter.'; grid.append(empty);
        }
        list.forEach(art=>{
            const fragment = $('#art-card').content.cloneNode(true);
            const image=fragment.querySelector('img');
            image.alt=art.title+' — '+art.artist;
            image.addEventListener('error',()=>image.closest('.art-media').classList.add('failed'),{once:true});
            image.src=art.image;
            fragment.querySelector('h3').textContent=art.title;
            fragment.querySelector('.art-meta').textContent=[art.artist,art.date].filter(Boolean).join(' · ');
            const save=fragment.querySelector('.save-art');
            const isSaved=saved.some(a=>a.id===art.id);
            save.textContent=isSaved?'♥':'♡';
            save.setAttribute('aria-pressed', String(isSaved));
            save.setAttribute('aria-label',(isSaved?'Remove ':'Save ')+art.title);
            save.addEventListener('click',()=>{
                saved=isSaved?saved.filter(a=>a.id!==art.id):[...saved,art];
                saveCollection(); renderArchive();
            });
            const add=fragment.querySelector('.add-art');
            const included=draft.works.some(a=>a.id===art.id);
            add.textContent=included?'✓':'+';
            add.setAttribute('aria-pressed',String(included));
            add.setAttribute('aria-label',(included?'Remove from exhibition: ':'Add to exhibition: ')+art.title);
            add.title=add.getAttribute('aria-label');
            add.addEventListener('click',()=>{
                if (included) draft.works=draft.works.filter(a=>a.id!==art.id);
                else if(draft.works.length>=6){status.textContent='This concept gallery supports up to six works.';return;}
                else draft.works=[...draft.works,art];
                saveDraft(); renderGallery(); renderArchive();
            });
            grid.append(fragment);
        });
    }
    function selectFilter(filter) {
        activeFilter=filter;
        document.querySelectorAll('.filter').forEach(btn=>{
            const selected=btn.dataset.filter===filter;
            btn.classList.toggle('active',selected);btn.setAttribute('aria-pressed',String(selected));
        });
        renderArchive();
    }
    async function search() {
        const id=++requestNumber;
        controller?.abort();
        const q=$('#search').value.trim();
        if(activeFilter==='saved'){renderArchive();return;}
        if(q.length<2 || !main.dataset.api) {
            results=featured.filter(a=>matches(a,q));
            activeSource=main.dataset.api?'Featured works':'Concept preview · sample collection';
            renderArchive();return;
        }
        controller=new AbortController();
        status.textContent='Searching the museum collection…';
        try {
            const url=new URL(main.dataset.api,window.location.href);
            url.searchParams.set('q',q);
            const response=await fetch(url,{signal:controller.signal,headers:{Accept:'application/json'}});
            if(!response.ok)throw new Error('Search unavailable');
            const data=await response.json();
            if(id!==requestNumber)return;
            results=data.data.map(restoreWork).filter(Boolean);
            activeSource='Art Institute of Chicago';
        } catch(e) {
            if(e.name==='AbortError' || id!==requestNumber)return;
            results=featured.filter(a=>matches(a,q));activeSource='Museum unavailable · sample collection';
        }
        renderArchive();
    }
    function reorder(from,to) {
        if(from===to || !Number.isInteger(from) || !Number.isInteger(to) || from<0 || from>=draft.works.length || to<0 || to>=draft.works.length)return;
        const list=[...draft.works];const [item]=list.splice(from,1);list.splice(to,0,item);draft.works=list;saveDraft();renderGallery();
    }
    function renderGallery() {
        $('#gallery-title').textContent=draft.title.trim()||'Untitled exhibition';
        $('#gallery').dataset.wall=draft.wall;
        document.querySelectorAll('.swatches [data-wall]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.wall===draft.wall)));
        const works=$('#gallery-works');works.replaceChildren();
        if(!draft.works.length){const p=document.createElement('p');p.textContent='Your wall is empty. Add artworks from the archive.';works.append(p);}
        draft.works.forEach((art,i)=>{
            const figure=document.createElement('figure');figure.className='gallery-work';figure.draggable=true;
            const image=document.createElement('img');image.src=art.image;image.alt=art.title;image.draggable=false;
            const title=document.createElement('p');title.textContent=art.title;
            const actions=document.createElement('div');actions.className='work-actions';
            [['←','Move left',()=>reorder(i,i-1),i===0],['→','Move right',()=>reorder(i,i+1),i===draft.works.length-1],['×','Remove artwork',()=>{draft.works=draft.works.filter(a=>a.id!==art.id);saveDraft();renderGallery();renderArchive();},false]].forEach(([label,name,handler,disabled])=>{
                const button=document.createElement('button');button.type='button';button.textContent=label;button.disabled=disabled;button.setAttribute('aria-label',name+': '+art.title);button.addEventListener('click',handler);actions.append(button);
            });
            figure.addEventListener('dragstart',e=>e.dataTransfer.setData('text/plain',String(i)));
            figure.addEventListener('dragover',e=>e.preventDefault());
            figure.addEventListener('drop',e=>{e.preventDefault();const value=e.dataTransfer.getData('text/plain');if(/^\d+$/.test(value))reorder(Number(value),i);});
            figure.append(image,title,actions);works.append(figure);
        });
    }
    document.querySelectorAll('.filter').forEach(button=>button.addEventListener('click',()=>{selectFilter(button.dataset.filter);search();}));
    $('#collection-button').addEventListener('click',()=>{$('#search').value='';selectFilter('saved');search();$('#archive').scrollIntoView({behavior:'smooth'});});
    $('#search').addEventListener('input',()=>{clearTimeout(searchTimer);controller?.abort();++requestNumber;searchTimer=setTimeout(search,450);});
    $('#search-form').addEventListener('submit',e=>{e.preventDefault();clearTimeout(searchTimer);search();});
    $('#exhibition-title').value=draft.title;
    $('#exhibition-title').addEventListener('input',e=>{draft.title=e.target.value;saveDraft();renderGallery();});
    document.querySelectorAll('.swatches button').forEach(button=>button.addEventListener('click',()=>{draft.wall=button.dataset.wall;saveDraft();renderGallery();}));
    $('#reset-draft').addEventListener('click',()=>{draft={title:defaults.title,wall:defaults.wall,works:[...defaults.works]};$('#exhibition-title').value=draft.title;saveDraft();renderGallery();renderArchive();});
    $('#fullscreen').addEventListener('click',async()=>{
        try { if(document.fullscreenElement)await document.exitFullscreen();else if($('#gallery').requestFullscreen)await $('#gallery').requestFullscreen();else throw new Error('Unavailable'); }
        catch { $('#draft-status').textContent='Full-screen mode is not available in this browser.'; }
    });
    renderGallery(); search();
}
