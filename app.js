(function(){
  var $=function(s,c){return (c||document).querySelector(s)}, $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var rp=function(n){return 'Rp '+Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.')};

  // sidebar (mobile)
  var mb=$('#menu-btn'), sb=$('#sidebar');
  if(mb&&sb){mb.addEventListener('click',function(e){e.stopPropagation();sb.classList.toggle('open')});
    document.addEventListener('click',function(e){if(sb.classList.contains('open')&&!sb.contains(e.target))sb.classList.remove('open')})}

  // konfirmasi
  $$('form[data-confirm]').forEach(function(f){f.addEventListener('submit',function(e){if(!confirm(f.getAttribute('data-confirm')))e.preventDefault()})});
  $$('select[data-autosubmit]').forEach(function(s){s.addEventListener('change',function(){s.form.submit()})});

  // form kunjungan: kartu hewan
  $$('.pet-pick').forEach(function(card){
    var cb=$('input[type=checkbox][name^="pet_ids"]',card), tipe=$('select[data-tipe]',card);
    function sync(){card.classList.toggle('is-on',cb.checked);if(tipe)card.setAttribute('data-tipe',tipe.value)}
    cb.addEventListener('change',sync); if(tipe)tipe.addEventListener('change',sync); sync();
  });

  // kasir: total langsung
  var co=$('#checkout');
  if(co){
    var diskon=$('#diskon'), bayar=$('#jumlah_bayar'), metode=$('#metode');
    function calc(){
      var sub=0;
      $$('input[name^="visit_ids"]',co).forEach(function(c){if(c.checked)sub+=parseInt(c.getAttribute('data-total'),10)||0});
      $$('.prod-row',co).forEach(function(r){var s=$('select',r),q=$('input',r),o=s.options[s.selectedIndex];
        if(s.value&&o)sub+=(parseInt(o.getAttribute('data-harga'),10)||0)*Math.max(0,parseInt(q.value,10)||0)});
      var d=Math.min(Math.max(parseInt(diskon.value,10)||0,0),sub), total=sub-d;
      $('#sum-sub').textContent=rp(sub);$('#sum-disc').textContent='- '+rp(d);$('#sum-total').textContent=rp(total);
      var b=parseInt(bayar.value,10)||0, kb=$('#sum-change');
      kb.textContent=(metode.value==='Tunai')?rp(Math.max(0,b-total)):'-';
      co.setAttribute('data-total',total);
    }
    co.addEventListener('input',calc);co.addEventListener('change',calc);calc();
    var pas=$('#uang-pas'); if(pas)pas.addEventListener('click',function(){bayar.value=co.getAttribute('data-total');calc()});
    var add=$('#add-prod'); if(add)add.addEventListener('click',function(){var rows=$$('.prod-row',co),last=rows[rows.length-1],c=last.cloneNode(true);
      $('select',c).value='';$('input',c).value=1;last.parentNode.insertBefore(c,add.parentNode);calc()});
  }

  // kalender
  var cal=$('#calendar');
  if(cal){
    var api=cal.getAttribute('data-api'), link=cal.getAttribute('data-link');
    var now=new Date(), y=now.getFullYear(), m=now.getMonth();
    var bulan=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    var pad=function(n){return n<10?'0'+n:''+n};
    function draw(marks){
      var first=new Date(y,m,1), startDow=(first.getDay()+6)%7, dim=new Date(y,m+1,0).getDate(), prevDim=new Date(y,m,0).getDate();
      $('#cal-title').textContent=bulan[m]+' '+y;
      var h=['Sen','Sel','Rab','Kam','Jum','Sab','Min'].map(function(d){return '<div class="dow">'+d+'</div>'}).join('');
      for(var i=0;i<42;i++){
        var d=i-startDow+1, cls='', label=d, ds='';
        if(d<1){label=prevDim+d;cls='other'}else if(d>dim){label=d-dim;cls='other'}
        else{ds=y+'-'+pad(m+1)+'-'+pad(d);var t=new Date();if(d===t.getDate()&&m===t.getMonth()&&y===t.getFullYear())cls+=' today';if(marks[ds])cls+=' has'}
        h+='<button type="button" class="'+cls+'" '+(ds?'data-d="'+ds+'"':'disabled')+'>'+label+'</button>';
      }
      var g=$('#cal-grid');g.innerHTML=h;
      $$('button[data-d]',g).forEach(function(b){b.addEventListener('click',function(){location.href=link+'?tanggal='+b.getAttribute('data-d')})});
    }
    function load(){draw({});fetch(api+'?bulan='+y+'-'+pad(m+1),{credentials:'same-origin'}).then(function(r){return r.json()}).then(draw).catch(function(){})}
    $('#cal-prev').addEventListener('click',function(){m--;if(m<0){m=11;y--}load()});
    $('#cal-next').addEventListener('click',function(){m++;if(m>11){m=0;y++}load()});
    load();
  }

  $$('[data-print]').forEach(function(b){b.addEventListener('click',function(){window.print()})});
})();
