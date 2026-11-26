// autoplay только видимых видео (витрина + before/after)
(function(){
  var vs = document.querySelectorAll('video[data-autoplay]');
  if (!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      var v = e.target;
      if (e.isIntersecting) v.play().catch(function(){});
      else v.pause();
    });
  }, {threshold: 0.25});
  vs.forEach(function(v){ io.observe(v); });
})();
