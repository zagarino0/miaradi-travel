(() => {
  const grid = document.getElementById('catalogue-grid');
  const count = document.getElementById('catalogue-count');
  const regionFilter = document.getElementById('catalogue-region');
  const themeFilter = document.getElementById('catalogue-theme');
  const durationFilter = document.getElementById('catalogue-duration');
  const periodFilter = document.getElementById('catalogue-period');
  const mapCount = document.getElementById('catalogue-map-count');
  const featuredTrack = document.getElementById('featured-circuits-track');
  const featuredDots = document.getElementById('featured-dots');
  const featuredPrev = document.getElementById('featured-prev');
  const featuredNext = document.getElementById('featured-next');
  const mapElement = document.getElementById('catalogue-map');
  const periodButton = document.querySelector('.period-filter-button');
  const periodMenu = document.getElementById('catalogue-period-menu');
  const periodButtonLabel = document.querySelector('.period-filter-label');
  const monthLabels = {all:'Période',janvier:'Janvier',fevrier:'Février',mars:'Mars',avril:'Avril',mai:'Mai',juin:'Juin',juillet:'Juillet',aout:'Août',septembre:'Septembre',octobre:'Octobre',novembre:'Novembre',decembre:'Décembre'};
  const monthAliases = {janvier:['janvier','january','januar'],fevrier:['février','fevrier','february','february'],mars:['mars','march'],avril:['avril','april'],mai:['mai','may'],juin:['juin','june'],juillet:['juillet','july'],aout:['août','aout','august'],septembre:['septembre','september'],octobre:['octobre','october'],novembre:['novembre','november'],decembre:['décembre','decembre','december']};
  function syncPeriodMenu(){
    if(!periodFilter || !periodButton || !periodMenu) return;
    const value=periodFilter.value || 'all';
    if(periodButtonLabel) periodButtonLabel.textContent=monthLabels[value] || 'Période';
    periodMenu.querySelectorAll('[data-period]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.period===value)));
  }
  function closePeriodMenu(){if(periodMenu && periodButton){periodMenu.hidden=true;periodButton.setAttribute('aria-expanded','false')}}
  if(periodButton && periodMenu && periodFilter){
    periodButton.addEventListener('click',()=>{
      const open=periodMenu.hidden;
      periodMenu.hidden=!open;
      periodButton.setAttribute('aria-expanded',String(open));
      if(open && window.matchMedia('(max-width: 760px)').matches){
        const rect=periodButton.getBoundingClientRect();
        const width=Math.min(244,window.innerWidth-24);
        const maxHeight=Math.min(Math.round(window.innerHeight*0.72),480);
        const estimatedHeight=Math.min(390,maxHeight);
        const left=Math.max(12,Math.min(rect.left,window.innerWidth-width-12));
        const top=rect.bottom+6+estimatedHeight<=window.innerHeight-12
          ? rect.bottom+6
          : Math.max(12,Math.min(rect.top-estimatedHeight-6,window.innerHeight-maxHeight-12));
        Object.assign(periodMenu.style,{position:'fixed',left:left+'px',top:top+'px',right:'auto',bottom:'auto',width:width+'px',maxHeight:maxHeight+'px',overflowY:'auto'});
      } else {
        periodMenu.style.position='';
        periodMenu.style.left='';
        periodMenu.style.top='';
        periodMenu.style.width='';
        periodMenu.style.maxHeight='';
        periodMenu.style.overflowY='';
      }
    });
    periodMenu.querySelectorAll('[data-period]').forEach(button=>button.addEventListener('click',()=>{periodFilter.value=button.dataset.period;syncPeriodMenu();closePeriodMenu();render();}));
    document.addEventListener('click',event=>{if(!event.target.closest('.period-filter-wrap'))closePeriodMenu()});
    document.addEventListener('keydown',event=>{if(event.key==='Escape')closePeriodMenu()});
    syncPeriodMenu();
  }

  const moodGrid = document.getElementById('travel-moods-grid');
  const selectedMoods = new Set();
  const moodKeywords = {
    royaumes: ['royaume','fady','culture','histoire','royal','palais','haute terre','antananarivo','antsirabe'],
    tsingy: ['tsingy','baobab','bemaraha','morondava','ouest','horizon','brousse'],
    lemuriens: ['lémurien','lemurien','endémique','endemique','biodiversité','biodiversite','nature','faune','andasibe','ranomafana'],
    lagon: ['nosy be','nosy-be','lagon','plage','île','ile','mer','baie','anakao','sainte-marie'],
    plateaux: ['plateau','haute terre','hautes terres','antananarivo','antsirabe','fianarantsoa','centre','haute-terre'],
    sud: ['sud','aride','bushland','isalo','toliara','tuléar','tulear','anosy','androy','ranohira']
  };
  const moodLabel = {royaumes:'Royaumes & Fady',tsingy:'Tsingy, baobabs, horizons',lemuriens:'Lémuriens & Endémiques',lagon:'Nosy Be & Lagon',plateaux:'Hauts Plateaux malgaches',sud:'Sud aride & Bushlands'};
  const moodText = circuit => normalizeRegion([
    circuit.title,circuit.summary,circuit.region,circuit.theme,
    ...(Array.isArray(circuit.itinerary)?circuit.itinerary.flatMap(day=>[day.location,day.title,day.subtitle,day.description]):[])
  ].filter(Boolean).join(' '));
  const matchesMood = (circuit,key) => {
    const text=moodText(circuit);
    return (moodKeywords[key]||[]).some(word=>text.includes(normalizeRegion(word)));
  };
  function updateMoodCards(){
    if(!moodGrid)return;
    moodGrid.querySelectorAll('[data-mood]').forEach(button=>{
      const key=button.dataset.mood;
      button.setAttribute('aria-pressed',String(selectedMoods.has(key)));
      const countNode=button.querySelector('[data-mood-count]');
      const available=getFilteredCircuits({ignoreMoods:true}).filter(c=>matchesMood(c,key)).length;
      if(countNode) countNode.textContent=String(available);
      button.setAttribute('aria-label',moodLabel[key]+', '+available+' circuit'+(available>1?'s':''));
    });
  }
  if(moodGrid) moodGrid.querySelectorAll('[data-mood]').forEach(button=>button.addEventListener('click',()=>{
    const key=button.dataset.mood;
    if(selectedMoods.has(key)) selectedMoods.delete(key); else selectedMoods.add(key);
    updateMoodCards();
    render();
  }));

  let circuits = [];
  let map = null;
  function getFilteredCircuits({ignoreMoods=false,ignoreFilter=null}={}) {
    const region = regionFilter?.value || 'all';
    const theme = themeFilter?.value || 'all';
    const duration = durationFilter?.value || 'all';
    const period = periodFilter?.value || 'all';
    return circuits.filter(c => {
      if(ignoreFilter!=='region' && region!=='all' && zoneForRegion(normal(c.region) || 'Madagascar')!==region) return false;
      if(ignoreFilter!=='theme' && theme!=='all' && normal(c.theme)!==theme) return false;
      if(!ignoreMoods && selectedMoods.size && ![...selectedMoods].some(key=>matchesMood(c,key))) return false;
      if(ignoreFilter!=='duration' && duration!=='all') {
        const min=Number(c.duration?.min || c.duration?.max || 0);
        const max=Number(c.duration?.max || c.duration?.min || 0);
        if(!min && !max) return false;
        const low=Math.min(min||max,max||min), high=Math.max(min||max,max||min);
        if(duration==='short' && !(low<=7 && high>=1)) return false;
        if(duration==='medium' && !(low<=14 && high>=8)) return false;
        if(duration==='long' && !(low<=21 && high>=15)) return false;
        if(duration==='extended' && high<22) return false;
      }
      if(ignoreFilter!=='period' && period!=='all') {
        const rawPeriod=c.period ?? c.travelPeriod ?? c.bestPeriod ?? c.recommendedPeriod ?? c.season ?? '';
        const itineraryText=Array.isArray(c.itinerary)?c.itinerary.flatMap(day=>[day.location,day.title,day.subtitle,day.description,day.overnight]).filter(Boolean).join(' '):'';
        const periodText=normalizeRegion([Array.isArray(rawPeriod)?rawPeriod.join(' '):String(rawPeriod),c.title,c.summary,itineraryText].filter(Boolean).join(' '));
        const aliases=monthAliases[period] || [];
        if(!aliases.some(alias=>periodText.includes(normalizeRegion(alias)))) return false;
      }
      return true;
    });
  }
  function updateFilterOptionCounts() {
    document.querySelectorAll('.catalogue-filter-custom').forEach(wrap=>{
      const select=wrap.closest('label')?.querySelector('select');
      if(!select) return;
      wrap.querySelectorAll('.catalogue-filter-menu button[data-value]').forEach(item=>{
        if(item.dataset.value==='all') return;
        let badge=item.querySelector('.filter-option-count');
        if(!badge){badge=document.createElement('span');badge.className='filter-option-count';item.appendChild(badge);}
        const ignored=select===regionFilter?'region':select===themeFilter?'theme':select===durationFilter?'duration':null;
        const matches=getFilteredCircuits({ignoreFilter:ignored});
        let valueCount=0;
        if(select===regionFilter) valueCount=matches.filter(c=>zoneForRegion(normal(c.region)||'Madagascar')===item.dataset.value).length;
        else if(select===themeFilter) valueCount=matches.filter(c=>normal(c.theme)===item.dataset.value).length;
        else if(select===durationFilter) valueCount=matches.filter(c=>{
          const min=Number(c.duration?.min||c.duration?.max||0),max=Number(c.duration?.max||c.duration?.min||0);
          if(!min&&!max)return false;
          const low=Math.min(min||max,max||min),high=Math.max(min||max,max||min);
          if(item.dataset.value==='short')return low<=7&&high>=1;
          if(item.dataset.value==='medium')return low<=14&&high>=8;
          if(item.dataset.value==='long')return low<=21&&high>=15;
          if(item.dataset.value==='extended')return high>=22;
          return true;
        }).length;
        badge.textContent=String(valueCount);
      });
    });
    if(periodMenu) periodMenu.querySelectorAll('[data-period]').forEach(item=>{
      if(item.dataset.period==='all') return;
      let badge=item.querySelector('.filter-option-count');
      if(!badge){badge=document.createElement('span');badge.className='filter-option-count';item.appendChild(badge);}
      badge.textContent=String(getFilteredCircuits({ignoreFilter:'period'}).filter(c=>{
        const raw=c.period ?? c.travelPeriod ?? c.bestPeriod ?? c.recommendedPeriod ?? c.season ?? '';
        const itineraryText=Array.isArray(c.itinerary)?c.itinerary.flatMap(day=>[day.location,day.title,day.subtitle,day.description,day.overnight]).filter(Boolean).join(' '):'';
        const searchable=normalizeRegion([Array.isArray(raw)?raw.join(' '):String(raw),c.title,c.summary,itineraryText].filter(Boolean).join(' '));
        return (monthAliases[item.dataset.period]||[]).some(alias=>searchable.includes(normalizeRegion(alias)));
      }).length);
    });
  }
  let markerLayer = null;
  // Les circuits sont regroupés dans neuf grandes zones de voyage MIARADI.
  // Les 23 régions administratives et les alias des destinations sont normalisés
  // avant le classement : le nom d'une région ne dépend jamais d'un simple mot
  // générique comme « nord », « est » ou « ouest ».
  const zones = [
    // Coordonnées ajustées pour placer chaque marqueur au cœur approximatif de sa zone géographique.
    {name:'NORD', lat:-12.30, lng:49.32, aliases:['nord','diana','antsiranana','diego suarez','diego-suarez']},
    {name:'NORD-EST', lat:-14.00, lng:49.90, aliases:['nord-est','nord est','analanjirofo','sava','sambava','antalaha','vohemar','andapa','fenoarivo atsinanana','mananara']},
    {name:'NORD-OUEST', lat:-15.72, lng:46.32, aliases:['nord-ouest','nord ouest','nord-oest','nord oest','boeny','mahajanga','majunga','sofia','antsohihy','betsiboka','maevatanana','fleuve sofia']},
    {name:'OUEST', lat:-20.25, lng:44.55, aliases:['ouest','menabe','morondava','melaky','maintirano','tsiribihina','bemaraha','tsingy de bemaraha','bekopaka']},
    {name:'EST', lat:-18.15, lng:49.40, aliases:['est','atsinanana','toamasina','tamatave','alaotra-mangoro','alaotra mangoro','ambatondrazaka','moramanga','ranomafana']},
    {name:'SUD', lat:-24.20, lng:46.60, aliases:['sud','androy','ambovombe','ihorombe','ihosy','ranohira','isalo','anosy','tolagnaro','fort-dauphin','fort dauphin','taolagnaro']},
    {name:'SUD-OUEST', lat:-23.35, lng:43.67, aliases:['sud-ouest','sud ouest','atsimo-andrefana','toliara','tulear','tuléar']},
    {name:'SUD-EST', lat:-23.35, lng:47.60, aliases:['sud-est','sud est','atsimo-atsinanana','farafangana','vangaindrano','vatovavy','mananjary','fitovinany','manakara']},
    {name:'HAUTE-TERRE', lat:-19.00, lng:47.30, aliases:['haute-terre','haute terre','hautes-terres','hautes terres','haute terres','analamanga','antananarivo','tananarive','vakinankaratra','antsirabe','itasy','mianinarivo','bongolava','tsiroanomandidy','haute matsiatra','fianarantsoa','amoron i mania','amoron mania','ambositra','andringitra','ambalavao']}
  ];
  const nationalLocation = {name:'MADAGASCAR', lat:-19.1, lng:46.7};
  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
  const normal = value => String(value || '').trim();
  const durationLabel = duration => {
    const min = Number(duration?.min || 0), max = Number(duration?.max || 0);
    if (min && max && min !== max) return min + '–' + max + ' jours';
    if (min || max) return (min || max) + ' jours';
    return 'Sur mesure';
  };
  const category = value => normal(value).toLocaleLowerCase('fr');
  const icon = name => {
    const paths = {pin:'<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',theme:'<path d="M4 5h16l-2 14H2L4 5Z"/><path d="M7 9h10M6 13h10"/>',calendar:'<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/>',arrow:'<path d="M5 12h14m-7-7 7 7-7 7"/>'};
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+paths[name]+'</svg>';
  };
  function fillFilter(select, values, label) {
    const old = select.value;
    select.replaceChildren(new Option(label, 'all'));
    values.sort((a,b)=>a.localeCompare(b,'fr')).forEach(value => select.add(new Option(value, value)));
    if ([...select.options].some(option=>option.value===old)) select.value=old;
  }

  function enhanceFilterDropdown(select, iconName, counts) {
    if (!select || select.dataset.customized === '1') return;
    const label = select.closest('label');
    if (!label) return;
    select.classList.add('filter-native-select');
    select.dataset.customized = '1';
    const wrap = document.createElement('div');
    wrap.className = 'catalogue-filter-custom';
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'catalogue-filter-trigger';
    trigger.setAttribute('aria-haspopup', 'true');
    trigger.setAttribute('aria-expanded', 'false');
    const paths = {
      pin: '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
      theme: '<path d="M12 3 4 7v5c0 5 8 9 8 9s8-4 8-9V7l-8-4Z"/>',
      clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'
    };
    trigger.innerHTML = '<svg class="filter-trigger-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (paths[iconName] || paths.theme) + '</svg><span class="filter-trigger-label"></span><svg class="filter-trigger-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>';
    const menu = document.createElement('div');
    menu.className = 'catalogue-filter-menu';
    menu.hidden = true;
    function refresh() {
      const selected = select.options[select.selectedIndex];
      const defaultLabels = {
        'catalogue-region': 'Région',
        'catalogue-theme': 'Thématique',
        'catalogue-duration': 'Durée'
      };
      const labelText = select.value === 'all'
        ? (defaultLabels[select.id] || (selected ? selected.textContent : ''))
        : (selected ? selected.textContent : '');
      trigger.querySelector('.filter-trigger-label').textContent = labelText;
      menu.querySelectorAll('button[data-value]').forEach(item => item.setAttribute('aria-pressed', String(item.dataset.value === select.value)));
    }
    function rebuild() {
      menu.replaceChildren();
      [...select.options].forEach(option => {
        const item = document.createElement('button');
        item.type = 'button';
        item.dataset.value = option.value;
        item.setAttribute('aria-pressed', String(option.value === select.value));
        const name = document.createElement('span');
        name.textContent = option.textContent;
        item.appendChild(name);
        if (counts && option.value !== 'all') {
          const number = document.createElement('span');
          number.className = 'filter-option-count';
          number.textContent = String(counts[option.value] || 0);
          item.appendChild(number);
        }
        item.addEventListener('click', (event) => {
          event.preventDefault();
          event.stopPropagation();
          select.value = option.value;
          select.dispatchEvent(new Event('change', { bubbles: true }));
          refresh();
          menu.hidden = true;
          trigger.setAttribute('aria-expanded', 'false');
        });
        menu.appendChild(item);
      });
      refresh();
    }
    trigger.addEventListener('click', (event) => {
      event.preventDefault();
      event.stopPropagation();
      const opening = menu.hidden;
      document.querySelectorAll('.catalogue-filter-menu, .period-filter-menu').forEach(other => { if (other !== menu) other.hidden = true; });
      document.querySelectorAll('.catalogue-filter-trigger, .period-filter-button').forEach(other => { if (other !== trigger) other.setAttribute('aria-expanded', 'false'); });
      menu.hidden = !opening;
      trigger.setAttribute('aria-expanded', String(opening));
    });
    label.insertBefore(wrap, select);
    wrap.append(trigger, menu);
    label.appendChild(select);
    select.addEventListener('change', refresh);
    rebuild();
  }
  document.addEventListener('click', event => {
    if (event.target.closest('.catalogue-filter-custom, .period-filter-wrap')) return;
    document.querySelectorAll('.catalogue-filter-menu, .period-filter-menu').forEach(menu => { menu.hidden = true; });
    document.querySelectorAll('.catalogue-filter-trigger, .period-filter-button').forEach(button => button.setAttribute('aria-expanded', 'false'));
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      document.querySelectorAll('.catalogue-filter-menu, .period-filter-menu').forEach(menu => { menu.hidden = true; });
      document.querySelectorAll('.catalogue-filter-trigger, .period-filter-button').forEach(button => button.setAttribute('aria-expanded', 'false'));
    }
  });

  function initMap() {
    if (!mapElement || !window.L || map) return;
    map = L.map(mapElement, {
      scrollWheelZoom:false,
      zoomControl:true,
      zoomSnap:0.5,
      maxBounds:[[-26.5,42.5],[-10.5,52.5]],
      maxBoundsViscosity:0.9
    }).setView([-18.8,48.2], 5.5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 12,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    markerLayer = L.layerGroup().addTo(map);
    window.setTimeout(() => map.invalidateSize(), 120);
  }
  function normalizeRegion(value) {
    return String(value || '')
      .toLocaleLowerCase('fr')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/[’']/g, ' ')
      .replace(/[_–—]/g, '-')
      .replace(/\s*-\s*/g, '-')
      .replace(/[^a-z0-9-]+/g, ' ')
      .replace(/\s+/g, ' ')
      .trim();
  }
  function zoneForRegion(region) {
    const key = normalizeRegion(region);
    if (!key) return null;

    // Reconnaître d'abord les neuf zones elles-mêmes.
    const directZone = zones.find(zone => normalizeRegion(zone.name) === key);
    if (directZone) return directZone.name;

    // Accepter explicitement les alias géographiques, en évitant les mots génériques
    // (nord/est/sud/ouest) comme seule correspondance lorsqu'ils font partie d'un titre.
    const matchesAny = aliases => aliases.some(alias => {
      const candidate = normalizeRegion(alias);
      return key === candidate || key.includes(candidate);
    });

    if (matchesAny(['nord – nord-ouest','nord-nord-ouest','nord-ouest','nord ouest','nord-oest','nord oest','boeny','mahajanga','majunga','sofia','antsohihy','betsiboka','maevatanana','fleuve sofia','nord-ouest de madagascar'])) return 'NORD-OUEST';
    if (matchesAny(['sud-ouest','sud ouest','atsimo-andrefana','toliara','tulear','tuléar'])) return 'SUD-OUEST';
    if (matchesAny(['sud-est','sud est','atsimo-atsinanana','farafangana','vangaindrano','vatovavy','mananjary','fitovinany','manakara'])) return 'SUD-EST';
    if (matchesAny(['nord-est','nord est','analanjirofo','sava','sambava','antalaha','vohemar','andapa','fenoarivo atsinanana','mananara'])) return 'NORD-EST';
    if (matchesAny(['haute-terre','haute terre','hautes-terres','hautes terres','haute terres','analamanga','antananarivo','tananarive','vakinankaratra','antsirabe','itasy','mianinarivo','bongolava','tsiroanomandidy','haute matsiatra','fianarantsoa','amoron i mania','amoron mania','ambositra','andringitra','ambalavao'])) return 'HAUTE-TERRE';
    if (matchesAny(['atsinanana','toamasina','tamatave','alaotra-mangoro','alaotra mangoro','ambatondrazaka','moramanga','ranomafana'])) return 'EST';
    if (matchesAny(['menabe','morondava','melaky','maintirano','tsiribihina','bemaraha','tsingy de bemaraha','bekopaka'])) return 'OUEST';
    if (matchesAny(['androy','ambovombe','ihorombe','ihosy','ranohira','isalo','anosy','tolagnaro','fort-dauphin','fort dauphin','taolagnaro'])) return 'SUD';
    if (matchesAny(['diana','antsiranana','diego suarez','diego-suarez'])) return 'NORD';
    if (matchesAny(['madagascar','itineraire national','circuit national'])) return 'MADAGASCAR';
    return null;
  }
  function locationFor(region) {
    const zoneName = zoneForRegion(region);
    if (zoneName === 'MADAGASCAR') return nationalLocation;
    return zones.find(zone => zone.name === zoneName) || null;
  }
  function renderMap(filteredCircuits) {
    if (!mapElement || !window.L) return;
    initMap();
    if (!map || !markerLayer) return;
    markerLayer.clearLayers();

    const active = filteredCircuits || circuits;
    const byZone = new Map();
    active.forEach(c => {
      const sourceRegion = normal(c.region);
      const routeText = [c.title, c.summary, sourceRegion].filter(Boolean).join(' ');
      let resolvedZones = [];
      if (sourceRegion && zoneForRegion(sourceRegion) !== 'MADAGASCAR') {
        const primaryZone = zoneForRegion(sourceRegion);
        if (primaryZone) resolvedZones = [primaryZone];
      }
      // Les circuits nationaux ou sans région peuvent apparaître dans plusieurs zones
      // si leur titre/description nomme des destinations correspondantes.
      if (!resolvedZones.length) {
        // Pour une détection à partir du titre/résumé, ignorer les mots-cardinaux
        // génériques (« nord », « sud », « est », « ouest ») : ils sur-déclenchent
        // plusieurs marqueurs pour un circuit national.
        const genericAliases = new Set(['nord','sud','est','ouest']);
        const textValue = normalizeRegion(routeText);
        resolvedZones = zones
          .filter(zone => zone.name !== 'MADAGASCAR' && zone.aliases.some(alias => {
            const a = normalizeRegion(alias);
            return a.length > 2 && !genericAliases.has(a) && textValue.includes(a);
          }))
          .map(zone => zone.name);
      }
      if (!resolvedZones.length && (!sourceRegion || zoneForRegion(sourceRegion) === 'MADAGASCAR')) {
        // Circuit couvrant Madagascar entier : repère national dédié.
        resolvedZones = ['MADAGASCAR'];
      }
      resolvedZones.forEach(zoneName => {
        if (!byZone.has(zoneName)) byZone.set(zoneName, []);
        byZone.get(zoneName).push({circuit:c, sourceRegion:sourceRegion || '(région non renseignée)'});
      });
    });

    if (mapCount) {
      const zoneCount = [...byZone.keys()].filter(name => name !== 'MADAGASCAR').length;
      mapCount.textContent = zoneCount + (zoneCount > 1 ? ' zones' : ' zone');
    }

    const unmappedRegions = [];
    const sortedZones = [...byZone.keys()].sort((a,b) => {
      if (a === 'MADAGASCAR') return 1;
      if (b === 'MADAGASCAR') return -1;
      return a.localeCompare(b,'fr');
    });
    sortedZones.forEach(zoneName => {
      const items = byZone.get(zoneName);
      const loc = zoneName === 'MADAGASCAR' ? nationalLocation : zones.find(zone => zone.name === zoneName);
      if (!loc) {
        unmappedRegions.push(...items.map(item => item.sourceRegion));
        return;
      }
      const marker = L.circleMarker([loc.lat,loc.lng], {
        radius: Math.min(12, 6 + Math.sqrt(items.length) * 2),
        color:'#fff8f5', weight:2, fillColor:'#922d20', fillOpacity:.95
      }).addTo(markerLayer);
      const label = zoneName === 'MADAGASCAR' ? 'Madagascar · itinéraires nationaux' : zoneName;
      marker.bindTooltip(label + ' · ' + items.length + (items.length > 1 ? ' circuits' : ' circuit'));
      marker.bindPopup('<strong>' + escapeHtml(label) + '</strong><br>' + items.length + (items.length > 1 ? ' circuits disponibles' : ' circuit disponible') + '<br><button type="button" class="map-filter-button" data-region="' + escapeHtml(zoneName) + '">Voir cette zone</button>');
      marker.on('popupopen', event => {
        const button = event.popup.getElement()?.querySelector('.map-filter-button');
        if (button) button.addEventListener('click', () => {
          if (zoneName === 'MADAGASCAR') {
            regionFilter.value = 'all';
            render();
          } else {
            const option = [...regionFilter.options].find(item => item.value === zoneName);
            if (option) {
              regionFilter.value = zoneName;
              render();
              document.getElementById('catalogue-grid')?.scrollIntoView({behavior:'smooth',block:'start'});
            }
          }
          map.closePopup();
        }, {once:true});
      });
    });
    if (unmappedRegions.length) {
      console.warn('[MIARADI map] Régions non classées dans les 9 zones :', [...new Set(unmappedRegions)]);
    }
    // Vue stable sur l'île entière, indépendamment des filtres actifs.
    map.setView([-18.8,46.9], 5.3, {animate:false});
  }
  let featuredTimer = null;
  const featuredEscape = escapeHtml;
  function renderFeatured() {
    if (!featuredTrack) return;
    // Éviter les timers/listeners empilés lorsque renderFeatured est rappelé au chargement ou après un filtre.
    if (featuredTimer) window.clearInterval(featuredTimer);
    featuredTimer = null;
    if (featuredTrack._featuredScrollEndHandler) {
      featuredTrack.removeEventListener('scrollend', featuredTrack._featuredScrollEndHandler);
      featuredTrack._featuredScrollEndHandler = null;
    }
    if (featuredTrack._featuredScrollResetTimer) {
      window.clearTimeout(featuredTrack._featuredScrollResetTimer);
      featuredTrack._featuredScrollResetTimer = null;
    }
    if (!circuits.length) {
      featuredTrack.innerHTML = '<p class="catalogue-empty">Aucun circuit publié pour le moment.</p>';
      return;
    }
    // Les filtres s'appliquent aussi aux circuits phares.
    const selectedRegion = regionFilter?.value || 'all';
    const selectedTheme = themeFilter?.value || 'all';
    const selectedDuration = durationFilter?.value || 'all';
    const selectedPeriod = periodFilter?.value || 'all';
    const matching = circuits.filter(c => {
      if (selectedRegion !== 'all' && zoneForRegion(normal(c.region) || 'Madagascar') !== selectedRegion) return false;
      if (selectedTheme !== 'all' && normal(c.theme) !== selectedTheme) return false;
      const days = Number(c.duration?.max || c.duration?.min || 0);
      if (selectedDuration === 'short' && (!days || days > 7)) return false;
      if (selectedDuration === 'medium' && (days < 8 || days > 14)) return false;
      if (selectedDuration === 'long' && (days < 15 || days > 21)) return false;
      if (selectedDuration === 'extended' && days < 22) return false;
      if (selectedPeriod !== 'all') {
        const rawPeriod = c.period ?? c.travelPeriod ?? c.bestPeriod ?? c.recommendedPeriod ?? '';
        const periodText = (Array.isArray(rawPeriod) ? rawPeriod.join(' ') : String(rawPeriod)).toLocaleLowerCase('fr');
        const periodAliases = monthAliases[selectedPeriod] || (selectedPeriod === 'dry' ? ['dry','saison sèche','saison seche','mai-octobre','mai à octobre','mai a octobre'] : selectedPeriod === 'wet' ? ['wet','saison humide','saison des pluies','novembre-avril','novembre à avril'] : []);
        // Le catalogue public ne fournit pas encore de période conseillée par circuit.
        // Ne pas exclure arbitrairement un circuit tant que cette donnée n'est pas renseignée.
        if (periodText && !periodAliases.some(alias => periodText.includes(alias))) return false;
      }
      return true;
    });
    const ranked = [...matching].sort((a,b) =>
      (Number(b.requestCount)||0) - (Number(a.requestCount)||0) ||
      Number(a.id||0) - Number(b.id||0)
    );
    // Afficher uniquement les trois circuits ayant le plus de demandes de devis.
    const featured = ranked.slice(0, 3);
    featuredTrack.innerHTML = featured.map(c => {
      const title = normal(c.title) || 'Circuit à découvrir';
      const image = normal(c.image);
      const region = normal(c.region) || 'Madagascar';
      const theme = normal(c.theme) || 'Découverte';
      const slug = normal(c.slug);
      const detailUrl = 'backend/public/circuit-detail.php?' + (slug ? 'slug='+encodeURIComponent(slug) : 'id='+encodeURIComponent(c.id));
      const galleryUrl = 'galerie.html?circuit=' + encodeURIComponent(slug || c.id);
      const mapLocations = locationsForCircuit(c);
      const mapLabel = mapLocations.map(location => location.name).join(', ') || region;
      const duration = durationLabel(c.duration);
      const rawTravelPeriod = c.period ?? c.travelPeriod ?? c.bestPeriod ?? c.recommendedPeriod ?? c.season ?? '';
      const travelPeriod = (Array.isArray(rawTravelPeriod) ? rawTravelPeriod : [rawTravelPeriod]).map(value => String(value || '').trim()).filter(Boolean).join(', ') || 'Période à définir';
      const quoteLabel = 'Demander un devis';
      return '<article class="featured-card circuit-card" data-circuit-map-card>'+
        '<a class="circuit-image-link featured-card-image" href="'+galleryUrl+'" aria-label="Voir la galerie : '+featuredEscape(title)+'">'+
          (image?'<img src="'+featuredEscape(image)+'" alt="'+featuredEscape(title)+'" loading="lazy" decoding="async" onerror="this.classList.add(\'image-unavailable\')">':'')+
          '<span class="featured-card-tag image-index">'+featuredEscape(theme)+'</span><span class="image-arrow" aria-hidden="true">↗</span></a>'+
        '<div class="catalogue-card-mini-map featured-card-mini-map" aria-label="Carte indicative du circuit : '+featuredEscape(mapLabel)+'" data-mini-map data-map-locations="'+featuredEscape(JSON.stringify(mapLocations))+'"></div>'+
        '<div class="featured-card-body circuit-overlay">'+
          '<span class="circuit-status">'+icon('clock')+'Sur demande</span>'+
          '<h3>'+featuredEscape(title)+'</h3>'+
          '<div class="featured-card-meta circuit-meta"><span>'+icon('calendar')+featuredEscape(duration)+'</span><span>'+icon('calendar')+featuredEscape(travelPeriod)+'</span><span>'+icon('pin')+featuredEscape(region)+'</span><span>'+icon('theme')+featuredEscape(theme)+'</span></div>'+
          '<div class="circuit-card-actions">'+
            '<a class="circuit-link circuit-discover-link" href="'+detailUrl+'">Découvrir le circuit <span class="discover-arrow">'+icon('arrow')+'</span></a>'+
            '<a class="button button-quote circuit-link" href="#contact" data-circuit="'+featuredEscape(c.id)+'"><span class="quote-plane">➤</span>'+quoteLabel+'</a>'+
          '</div>'+
        '</div></article>';
    }).join('');
    initCardMiniMaps(featuredTrack);
    // Présentation statique : aucune carte clone, aucun défilement automatique ni navigation carrousel.
    if (featuredPrev) featuredPrev.hidden = true;
    if (featuredNext) featuredNext.hidden = true;
    if (featuredDots) featuredDots.replaceChildren();
    featuredTrack.scrollLeft = 0;
    initCardMiniMaps(featuredTrack);
  }
  const routeStops = [
    {name:'Antananarivo',lat:-18.8792,lng:47.5079,aliases:['antananarivo','tananarive','tana']},
    {name:'Moramanga',lat:-18.947,lng:48.230,aliases:['moramanga']},
    {name:'Andasibe',lat:-18.934,lng:48.413,aliases:['andasibe','perinet','périnet']},
    {name:'Toamasina',lat:-18.149,lng:49.402,aliases:['toamasina','tamatave']},
    {name:'Foulpointe',lat:-17.667,lng:49.508,aliases:['foulpointe','mahambo']},
    {name:'Sainte-Marie',lat:-16.850,lng:49.917,aliases:['sainte marie','nosy boraha','ile sainte marie','île sainte-marie']},
    {name:'Manambato',lat:-18.783,lng:49.133,aliases:['manambato']},
    {name:'Ankanin’ny Nofy',lat:-18.583,lng:49.283,aliases:['ankanin ny nofy','ankanin’ny nofy']},
    {name:'Antsirabe',lat:-19.865,lng:47.034,aliases:['antsirabe']},
    {name:'Ambositra',lat:-20.530,lng:47.243,aliases:['ambositra']},
    {name:'Fianarantsoa',lat:-21.453,lng:47.085,aliases:['fianarantsoa']},
    {name:'Ranomafana',lat:-21.253,lng:47.453,aliases:['ranomafana']},
    {name:'Manakara',lat:-22.145,lng:48.006,aliases:['manakara']},
    {name:'Morondava',lat:-20.284,lng:44.317,aliases:['morondava']},
    {name:'Bekopaka',lat:-19.000,lng:44.533,aliases:['bekopaka']},
    {name:'Toliara',lat:-23.350,lng:43.667,aliases:['toliara','tulear','tuléar']},
    {name:'Isalo / Ranohira',lat:-22.550,lng:45.400,aliases:['isalo','ranohira']},
    {name:'Taolagnaro',lat:-25.032,lng:46.983,aliases:['taolagnaro','tolagnaro','fort dauphin','fort-dauphin']},
    {name:'Mahajanga',lat:-15.716,lng:46.317,aliases:['mahajanga','majunga']},
    {name:'Antsohihy',lat:-14.879,lng:47.987,aliases:['antsohihy']},
    {name:'Antsiranana',lat:-12.276,lng:49.291,aliases:['antsiranana','diego suarez','diego-suarez']},
    {name:'Ankarana',lat:-12.950,lng:49.100,aliases:['ankarana']},
    {name:'Nosy Be',lat:-13.333,lng:48.267,aliases:['nosy be']},
    {name:'Maroantsetra',lat:-15.433,lng:49.733,aliases:['maroantsetra']},
    {name:'Sambava',lat:-14.267,lng:50.167,aliases:['sambava']},
    {name:'Andringitra',lat:-22.150,lng:46.900,aliases:['andringitra']},
    {name:'Anakao',lat:-23.667,lng:43.633,aliases:['anakao']}
  ];
  function locationsForCircuit(circuit) {
    // Marqueurs dérivés exclusivement du programme jour par jour fourni par l'API.
    // Le titre, le résumé et la région ne servent pas à inventer un itinéraire.
    const itinerary = Array.isArray(circuit.itinerary) ? [...circuit.itinerary] : [];
    itinerary.sort((a, b) => Number(a.day || 0) - Number(b.day || 0));
    const locations = [];
    const seen = new Set();

    itinerary.forEach((day, index) => {
      const source = [day.location, day.title, day.subtitle, day.description, day.overnight]
        .filter(Boolean).join(' ');
      const normalized = normalizeRegion(source);
      const matches = [];
      routeStops.forEach(stop => {
        const positions = stop.aliases
          .map(alias => normalized.indexOf(normalizeRegion(alias)))
          .filter(position => position >= 0);
        if (positions.length) matches.push({...stop, position: Math.min(...positions)});
      });
      matches.sort((a, b) => a.position - b.position);
      matches.forEach(stop => {
        if (seen.has(stop.name)) return;
        seen.add(stop.name);
        locations.push({
          name: stop.name,
          lat: stop.lat,
          lng: stop.lng,
          day: Number(day.day) || index + 1
        });
      });
    });

    // Aucun marqueur générique ou point de remplacement : sans lieu reconnu,
    // la vignette conserve sa photo.
    return locations;
  }
  function initCardMiniMaps(container) {
    if (!container || !window.L) return;
    container.querySelectorAll('[data-mini-map]').forEach(mapNode => {
      const card = mapNode.closest('[data-circuit-map-card]');
      const imageLink = card?.querySelector('.catalogue-card-image, .featured-card-image');
      if (!card || !imageLink || mapNode.dataset.ready === '1') return;
      let miniMap = null;
      const showMap = () => {
        card.classList.add('is-map-visible');
        if (!miniMap) {
          let locations = [];
          try { locations = JSON.parse(mapNode.dataset.mapLocations || '[]'); } catch (_) {}
          miniMap = L.map(mapNode, {zoomControl:false, attributionControl:true, scrollWheelZoom:false, dragging:false, doubleClickZoom:false, touchZoom:false, boxZoom:false, keyboard:false}).setView([-18.8,48.2], 5);
          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:12, attribution:'© OpenStreetMap'}).addTo(miniMap);
          const routePoints = locations.map(location => [location.lat,location.lng]);
          if (!locations.length) {
            card.classList.add('is-map-unavailable');
            card.classList.remove('is-map-visible');
            return;
          }
          card.classList.remove('is-map-unavailable');
          locations.forEach((location,index) => {
            L.marker([location.lat,location.lng], {
              icon:L.divIcon({className:'catalogue-mini-map-marker',html:'<span></span>',iconSize:[20,24],iconAnchor:[10,20]})
            }).addTo(miniMap).bindTooltip('Jour '+(location.day || index+1)+' · '+escapeHtml(location.name));
          });
          if (locations.length > 1) {
            const bounds = L.latLngBounds(routePoints);
            miniMap.fitBounds(bounds.pad(.22), {animate:false,maxZoom:8, padding:[8,8]});
          } else {
            miniMap.setView(routePoints[0], 7, {animate:false});
          }
          mapNode.dataset.ready = '1';
          window.setTimeout(() => miniMap && miniMap.invalidateSize(), 100);
        } else {
          window.setTimeout(() => miniMap && miniMap.invalidateSize(), 50);
        }
      };
      const showPhoto = () => {
        card.classList.remove('is-map-visible');
      };
      card.addEventListener('mouseenter',showMap);
      card.addEventListener('mouseleave',showPhoto);
      card.addEventListener('focusin',showMap);
      card.addEventListener('focusout',event => { if (!card.contains(event.relatedTarget)) showPhoto(); });
    });
  }
  function render() {
    if (!regionFilter || !themeFilter || !durationFilter || !periodFilter) return;
    const filtered = getFilteredCircuits();
    if (count) count.textContent = filtered.length + (filtered.length>1 ? ' circuits disponibles' : ' circuit disponible');
    updateMoodCards();
    updateFilterOptionCounts();
    renderFeatured();
    renderMap(filtered);
    if (!grid) return;
    if(!filtered.length){grid.innerHTML='<p class="catalogue-empty">Aucun circuit ne correspond à ces filtres. Essayez une autre sélection.</p>';renderMap(filtered);return;}
    grid.innerHTML = filtered.map(c => {
      const slug = normal(c.slug), title = normal(c.title) || 'Circuit à découvrir';
      const image = normal(c.image);
      const detailUrl = 'backend/public/circuit-detail.php?' + (slug ? 'slug='+encodeURIComponent(slug) : 'id='+encodeURIComponent(c.id));
      const galleryUrl = 'galerie.html?circuit='+encodeURIComponent(slug || c.id);
      const region = normal(c.region) || 'Madagascar';
      const theme = normal(c.theme) || 'Découverte';
      const rawPeriod = c.period ?? c.travelPeriod ?? c.bestPeriod ?? c.recommendedPeriod ?? c.season ?? '';
      const period = (Array.isArray(rawPeriod) ? rawPeriod : [rawPeriod]).map(value => normal(value)).filter(Boolean).join(', ') || 'Période à définir';
      const mapLocations = locationsForCircuit(c);
      const mapLabel = mapLocations.map(location => location.name).join(', ') || region;
      return '<article class="catalogue-card" data-circuit-map-card>'+
        '<div class="catalogue-card-visual">'+
          '<a class="catalogue-card-image" href="'+galleryUrl+'" aria-label="Voir les photos de '+escapeHtml(title)+'">'+(image?'<img src="'+escapeHtml(image)+'" alt="'+escapeHtml(title)+'" loading="lazy" decoding="async" onerror="this.classList.add(\'image-unavailable\')">':'')+'<span class="catalogue-card-region">'+escapeHtml(region)+'</span></a>'+
          '<div class="catalogue-card-mini-map" aria-label="Carte indicative du circuit : '+escapeHtml(mapLabel)+'" data-mini-map data-map-locations="'+escapeHtml(JSON.stringify(mapLocations))+'"></div>'+
        '</div>'+
        '<div class="catalogue-card-body"><h2>'+escapeHtml(title)+'</h2><p>'+escapeHtml(normal(c.summary) || 'Un itinéraire pour découvrir les paysages, la culture et les rencontres de Madagascar.')+'</p><div class="catalogue-facts catalogue-facts-columns" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);column-gap:18px;row-gap:10px"><div class="catalogue-facts-column" style="display:grid;align-content:start;gap:10px"><span>'+icon('calendar')+escapeHtml(durationLabel(c.duration))+'</span><span>'+icon('pin')+escapeHtml(region)+'</span></div><div class="catalogue-facts-column" style="display:grid;align-content:start;gap:10px"><span>'+icon('calendar')+escapeHtml(period)+'</span><span>'+icon('theme')+escapeHtml(theme)+'</span></div></div><div class="catalogue-card-actions"><a href="'+galleryUrl+'">Voir les photos ↗</a><a class="catalogue-detail" href="'+detailUrl+'">Découvrir le circuit '+icon('arrow')+'</a></div></div></article>';
    }).join('');
    initCardMiniMaps(grid);

    if(window.lucide) window.lucide.createIcons();
  }

  // Ouvrir le formulaire modal avec le circuit cliqué déjà sélectionné.
  const quoteModal = document.getElementById('circuit-quote-modal');
  const quoteForm = document.getElementById('circuit-quote-form');
  const quoteStatus = document.getElementById('quote-modal-status');
  const quoteSubmit = quoteForm?.querySelector('button[type="submit"]');
  let quoteReturnFocus = null;
  const closeQuoteModal = () => {
    if (!quoteModal) return;
    quoteModal.hidden = true;
    quoteModal.setAttribute('aria-hidden','true');
    document.body.classList.remove('quote-modal-open');
    quoteReturnFocus?.focus();
  };
  const openQuoteModal = (circuitId, circuitTitle, trigger) => {
    if (!quoteModal || !quoteForm) return;
    quoteReturnFocus = trigger;
    quoteForm.reset();
    document.getElementById('quote-circuit-id').value = String(circuitId);
    document.getElementById('quote-circuit-name').value = circuitTitle;
    quoteStatus.textContent = '';
    quoteStatus.dataset.state = '';
    quoteModal.hidden = false;
    quoteModal.setAttribute('aria-hidden','false');
    document.body.classList.add('quote-modal-open');
    window.setTimeout(() => document.getElementById('quote-full-name')?.focus(), 30);
  };
  document.addEventListener('click', event => {
    const quoteLink = event.target.closest('.featured-card [data-circuit]');
    if (quoteLink) {
      event.preventDefault();
      const id = quoteLink.dataset.circuit;
      const circuit = circuits.find(item => String(item.id) === String(id));
      openQuoteModal(id, circuit?.title || quoteLink.closest('.featured-card')?.querySelector('h3')?.textContent?.trim() || 'Circuit choisi', quoteLink);
      return;
    }
    if (event.target.closest('[data-quote-close]') || event.target === quoteModal) closeQuoteModal();
  });
  document.addEventListener('keydown', event => { if (event.key === 'Escape' && quoteModal && !quoteModal.hidden) closeQuoteModal(); });
  quoteForm?.addEventListener('submit', async event => {
    event.preventDefault();
    if (!quoteForm.reportValidity()) return;
    const values = new FormData(quoteForm);
    const departureDate = values.get('departureDate') || null;
    const returnDate = values.get('returnDate') || null;
    if (departureDate && returnDate && returnDate < departureDate) {
      quoteStatus.textContent = 'La date de retour doit être égale ou postérieure à la date de départ.';
      quoteStatus.dataset.state = 'error';
      document.getElementById('quote-return').focus();
      return;
    }
    const phone = String(values.get('phone') || '').trim();
    if (!/[0-9]{7,}/.test(phone)) {
      quoteStatus.textContent = 'Veuillez saisir un numéro de téléphone ou WhatsApp valide.';
      quoteStatus.dataset.state = 'error';
      document.getElementById('quote-phone').focus();
      return;
    }
    quoteSubmit.disabled = true;
    quoteSubmit.textContent = 'Envoi en cours…';
    quoteStatus.textContent = 'Transmission de votre demande en cours…';
    quoteStatus.dataset.state = '';
    const payload = {
      fullName: String(values.get('fullName') || '').trim(),
      email: String(values.get('email') || '').trim(),
      phone,
      departureDate,
      returnDate,
      travelerCount: values.get('travelerCount') ? Number(values.get('travelerCount')) : null,
      circuitId: Number(values.get('circuitId')),
      message: String(values.get('message') || '').trim(),
      language: 'fr',
      privacyConsent: values.get('privacyConsent') === 'on'
    };
    try {
      const response = await fetch('backend/public/api/quotes.php', {
        method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json'}, body:JSON.stringify(payload)
      });
      const result = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(result?.error?.message || 'Votre demande n’a pas pu être envoyée. Réessayez.');
      const reference = result?.data?.id;
      quoteStatus.textContent = 'Merci ' + payload.fullName + ', votre demande de devis a bien été enregistrée' + (reference ? ' (référence #' + reference + ')' : '') + '.';
      quoteStatus.dataset.state = 'success';
      quoteForm.reset();
      document.getElementById('quote-circuit-id').value = String(payload.circuitId);
      document.getElementById('quote-circuit-name').value = String(values.get('circuitName') || '');
    } catch (error) {
      quoteStatus.textContent = error.message || 'Une erreur est survenue. Veuillez réessayer.';
      quoteStatus.dataset.state = 'error';
    } finally {
      quoteSubmit.disabled = false;
      quoteSubmit.textContent = 'Envoyer ma demande de devis ↗';
    }
  });

  [regionFilter,themeFilter,durationFilter,periodFilter].filter(Boolean).forEach(select=>select.addEventListener('change',()=>{if(select===periodFilter)syncPeriodMenu();render()}));
  fetch('backend/public/api/circuits.php?lang=fr',{headers:{Accept:'application/json'},cache:'no-store'})
    .then(response=>{if(!response.ok)throw new Error('Le catalogue est momentanément indisponible.');return response.json();})
    .then(payload=>{
      if(!Array.isArray(payload.data))throw new Error(payload.error?.message || 'Impossible de charger les circuits.');
      circuits=payload.data;
      updateMoodCards();
      renderFeatured();
      fillFilter(regionFilter,zones.map(zone=>zone.name),'Toutes les régions');
      fillFilter(themeFilter,[...new Set(circuits.map(c=>normal(c.theme)).filter(Boolean))],'Toutes les thématiques');
      const regionCounts = {};
      circuits.forEach(c => { const zone = zoneForRegion(normal(c.region) || 'Madagascar'); if (zone) regionCounts[zone] = (regionCounts[zone] || 0) + 1; });
      enhanceFilterDropdown(regionFilter, 'pin', regionCounts);
      enhanceFilterDropdown(themeFilter, 'theme');
      enhanceFilterDropdown(durationFilter, 'clock');
      updateMoodCards();
      updateFilterOptionCounts();
      render();
      renderMap(circuits);
    })
    .catch(error=>{
      if (count) count.textContent='Catalogue indisponible';
      if (grid) grid.innerHTML='<p class="catalogue-error">'+escapeHtml(error.message)+' Réessayez dans quelques instants.</p>';
      if (featuredTrack) featuredTrack.innerHTML='<p class="catalogue-error">'+escapeHtml(error.message)+' Réessayez dans quelques instants.</p>';
      renderMap([]);
    });
})();
