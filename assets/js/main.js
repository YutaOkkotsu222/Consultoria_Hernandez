(function(){
  const nav = document.querySelector('.navbar');
  if(!nav) return;
  const onScroll = () => {
    if(window.scrollY > 12){
      nav.classList.add('shadow-sm');
    }else{
      nav.classList.remove('shadow-sm');
    }
  };
  window.addEventListener('scroll', onScroll);
  onScroll();
})();
