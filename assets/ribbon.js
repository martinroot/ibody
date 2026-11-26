// Лента: автоскролл вправо каждые 3с, бесшовный цикл, ховер — пауза.
(function(){
  var rb = document.getElementById('ribbon');
  if (!rb) return;
  var track = document.getElementById('rbTrack');
  var items = [].slice.call(track.querySelectorAll('.rb-item'));
  var half = Math.ceil(items.length / 2); // кол-во уникальных
  var step = 0, timer = null, paused = false;

  function itemStep(){
    var it = items[0];
    return it.offsetWidth + parseFloat(getComputedStyle(track).gap || 10);
  }

  function tick(){
    if (paused) return;
    if (!step) step = itemStep();
    track.scrollBy({left: step, behavior: 'smooth'});
  }

  // бесшовность: когда доскроллили до копии — мгновенный откат на ширину первой половины
  function normalize(){
    var oneHalf = half * itemStep();
    if (track.scrollLeft >= oneHalf + step/2) {
      track.scrollLeft -= oneHalf;
    }
  }
  track.addEventListener('scroll', function(){
    // проверять после завершения smooth-скролла
    clearTimeout(track._nt);
    track._nt = setTimeout(normalize, 420);
  });

  rb.addEventListener('mouseenter', function(){ paused = true; });
  rb.addEventListener('mouseleave', function(){ paused = false; });

  // видео: играем только видимые
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function(es){
      es.forEach(function(e){
        var v = e.target;
        if (e.isIntersecting && !paused) v.play().catch(function(){});
        else v.pause();
      });
    }, {root: rb, threshold: .4});
    items.forEach(function(it){
      var v = it.querySelector('video');
      if (v) io.observe(v);
    });
  }

  // после первого laytout шаг известен
  setTimeout(function(){ step = itemStep(); start(); }, 300);
  function start(){ timer = setInterval(tick, 3000); }
  window.addEventListener('resize', function(){ step = itemStep(); });
})();
