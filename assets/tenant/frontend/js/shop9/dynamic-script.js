/* Write Custom js Here */
(function(){
if(document.getElementById('luxury-red-page-theme'))return;
var style=document.createElement('style');
style.id='luxury-red-page-theme';
style.textContent=`
:root{--lux-red:#ed1124;--lux-red-dark:#b50618;--lux-purple:#4b075f;--lux-ink:#18121d;--lux-muted:#746d78;--lux-bg:#f7f7fa;--lux-border:#ebe7ef}
body.hexfashion{background:var(--lux-bg)!important;color:var(--lux-ink)}
body.hexfashion .container-one{max-width:1650px!important}
body.hexfashion section{position:relative}
body.hexfashion .collection-area,
body.hexfashion .featured-area,
body.hexfashion .store-area,
body.hexfashion .deal-area,
body.hexfashion .flash-store-area,
body.hexfashion .feedback-area,
body.hexfashion .blog-area,
body.hexfashion .promo-area,
body.hexfashion .brand-area{padding-top:38px!important;padding-bottom:38px!important}
body.hexfashion .section-title{margin-bottom:22px!important;display:flex!important;align-items:center!important;justify-content:space-between!important}
body.hexfashion .section-title .title,
body.hexfashion .feedback-area .single-feedback-left-contents-title{font-size:30px!important;font-weight:750!important;letter-spacing:-.02em!important;color:var(--lux-ink)!important}
body.hexfashion .section-title .title:after{content:'';display:inline-block;width:42px;height:4px;border-radius:8px;background:linear-gradient(90deg,var(--lux-red),#ff6672);margin-left:14px;vertical-align:middle}
body.hexfashion .view-all{color:var(--lux-muted)!important;font-weight:600!important}
body.hexfashion .view-all:hover{color:var(--lux-red)!important}

body.hexfashion .global-card{height:100%!important;background:#fff!important;border:1px solid var(--lux-border)!important;border-radius:16px!important;overflow:hidden!important;box-shadow:0 8px 26px rgba(31,18,40,.06)!important;padding-bottom:16px!important;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease!important}
body.hexfashion .global-card:hover{transform:translateY(-6px)!important;box-shadow:0 18px 38px rgba(60,12,54,.13)!important;border-color:rgba(237,17,36,.28)!important}
body.hexfashion .global-card-thumb{background:linear-gradient(145deg,#faf9fb,#f0edf3)!important;min-height:250px!important;padding:18px!important;display:flex!important;align-items:center!important;justify-content:center!important}
body.hexfashion .global-card-thumb img{max-height:225px!important;width:100%!important;object-fit:contain!important;transition:transform .3s ease!important}
body.hexfashion .global-card:hover .global-card-thumb img{transform:scale(1.045)!important}
body.hexfashion .global-card-contents{padding:16px 17px 0!important}
body.hexfashion .global-card-contents-title{font-size:17px!important;font-weight:700!important;line-height:1.35!important;color:var(--lux-ink)!important}
body.hexfashion .flash-prices{color:var(--lux-red)!important;font-size:19px!important;font-weight:800!important}
body.hexfashion .flash-old-prices{color:#aaa!important}
body.hexfashion .global-card-thumb-badge{background:linear-gradient(135deg,var(--lux-red-dark),var(--lux-red))!important;border-radius:7px!important;color:#fff!important;padding:6px 9px!important}
body.hexfashion .global-card-thumb-icons .icon,
body.hexfashion .add-to-cart-btn{border-radius:50%!important;background:#fff!important;color:var(--lux-red)!important;box-shadow:0 5px 14px rgba(33,14,37,.12)!important}
body.hexfashion .global-card-thumb-icons .icon:hover,
body.hexfashion .add-to-cart-btn:hover{background:var(--lux-red)!important;color:#fff!important}

body.hexfashion .collection-wrapper>.row{margin:0!important;border-radius:20px!important;overflow:hidden!important;background:linear-gradient(120deg,#270025 0%,#79022b 48%,#22074f 100%)!important;box-shadow:0 18px 45px rgba(55,0,45,.18)!important}
body.hexfashion .collection-area .single-collection{min-height:320px!important;background-color:transparent!important}
body.hexfashion .collection-area .collection-wrapper-contents{background:rgba(26,0,28,.72)!important;color:#fff!important;border:1px solid rgba(255,255,255,.16)!important;border-radius:16px!important;padding:32px!important;backdrop-filter:blur(8px)!important}
body.hexfashion .collection-wrapper-contents-title{color:#fff!important;font-size:38px!important;font-weight:800!important}
body.hexfashion .collection-wrapper-contents-subtitle{color:#ff8791!important;letter-spacing:.18em!important;text-transform:uppercase!important}
body.hexfashion .cmn-btn{border-radius:8px!important;font-weight:750!important}
body.hexfashion .cmn-btn-bg-2{background:linear-gradient(135deg,var(--lux-red-dark),var(--lux-red))!important;color:#fff!important;border:0!important;box-shadow:0 10px 24px rgba(237,17,36,.24)!important}

body.hexfashion .store-tab-contents{background:#fff!important;border:1px solid var(--lux-border)!important;border-radius:16px!important;padding:12px!important;box-shadow:0 8px 26px rgba(31,18,40,.06)!important}
body.hexfashion .store-tabs li{border-radius:10px!important;padding:13px 16px!important;margin:3px 0!important;color:#5d5662!important;font-weight:600!important;transition:.2s!important}
body.hexfashion .store-tabs li:hover{background:#fff1f3!important;color:var(--lux-red)!important}
body.hexfashion .store-tabs li.active{background:linear-gradient(135deg,var(--lux-red-dark),var(--lux-red))!important;color:#fff!important;box-shadow:0 8px 18px rgba(237,17,36,.22)!important}

body.hexfashion .deal-wrapper{min-height:330px!important;border-radius:20px!important;overflow:hidden!important;background-color:#3b002f!important;background-image:linear-gradient(100deg,rgba(108,0,31,.94),rgba(44,0,62,.78))!important;box-shadow:0 18px 45px rgba(69,0,51,.18)!important}
body.hexfashion .deal-content{padding:46px!important}
body.hexfashion .deal-content-title{color:#fff!important;font-size:38px!important;font-weight:800!important}
body.hexfashion .deal-content-para{color:rgba(255,255,255,.78)!important;font-size:17px!important}
body.hexfashion .deal-content .cmn-btn{background:#fff!important;color:var(--lux-red-dark)!important}
body.hexfashion .countdown-para{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.16)!important;border-radius:10px!important;color:#fff!important}

body.hexfashion .feedback-area{background:linear-gradient(180deg,#faf8fb,#f3eef6)!important}
body.hexfashion .single-feedback-left,
body.hexfashion .single-feedback{background:#fff!important;border:1px solid var(--lux-border)!important;border-radius:16px!important;padding:26px!important;box-shadow:0 10px 28px rgba(36,14,45,.07)!important}
body.hexfashion .single-feedback-left-contents-para-two,
body.hexfashion .single-feedback-contents-para{color:var(--lux-muted)!important;line-height:1.8!important}

body.hexfashion .single-blog-two{background:#fff!important;border:1px solid var(--lux-border)!important;border-radius:16px!important;overflow:hidden!important;box-shadow:0 8px 26px rgba(31,18,40,.06)!important;transition:.25s!important}
body.hexfashion .single-blog-two:hover{transform:translateY(-5px)!important;box-shadow:0 17px 36px rgba(53,15,48,.12)!important}
body.hexfashion .single-blog-two-thumbs img{width:100%!important;height:230px!important;object-fit:cover!important}
body.hexfashion .single-blog-two-thumbs-date{background:linear-gradient(135deg,var(--lux-red-dark),var(--lux-red))!important;border-radius:10px!important;color:#fff!important}
body.hexfashion .single-blog-two-contents{padding:0 18px 20px!important}
body.hexfashion .single-blog-two-contents-title{font-weight:750!important;color:var(--lux-ink)!important}
body.hexfashion .single-blog-two-contents-tags{color:#a094a2!important}

body.hexfashion .brand-area{background:#fff4f6!important}
body.hexfashion .single-brand{background:#fff!important;border:1px solid #f1dfe5!important;border-radius:14px!important;padding:20px!important;filter:grayscale(1)!important;opacity:.78!important;transition:.2s!important}
body.hexfashion .single-brand:hover{filter:none!important;opacity:1!important;transform:translateY(-3px)!important}
body.hexfashion .promo-area .row{row-gap:18px!important}
body.hexfashion .single-promo{height:100%!important;background:#fff!important;border:1px solid var(--lux-border)!important;border-radius:16px!important;padding:24px!important;box-shadow:0 7px 22px rgba(34,16,39,.05)!important}
body.hexfashion .single-promo-icon{background:linear-gradient(135deg,#6f064f,#b30842)!important;color:#fff!important;border-radius:50%!important;width:58px!important;height:58px!important}
body.hexfashion .single-promo-contents-title{font-weight:750!important;color:var(--lux-ink)!important}

body.hexfashion .footer-area{background:linear-gradient(120deg,#520033 0%,#27002e 52%,#120020 100%)!important;color:#fff!important;border-top:4px solid var(--lux-red)!important}
body.hexfashion .footer-area .footer-top{border-color:rgba(255,255,255,.12)!important}
body.hexfashion .footer-area .widget-title,
body.hexfashion .footer-area .widget-titile,
body.hexfashion .footer-area a{color:#fff!important}
body.hexfashion .footer-area p,
body.hexfashion .footer-area li{color:rgba(255,255,255,.72)!important}
body.hexfashion .footer-social-list a{background:rgba(255,255,255,.1)!important;border:1px solid rgba(255,255,255,.15)!important;border-radius:50%!important}
body.hexfashion .footer-social-list a:hover{background:var(--lux-red)!important}
body.hexfashion .copyright-area{background:#100019!important;color:rgba(255,255,255,.7)!important}

body.hexfashion .header-style-01{background:#fff!important;box-shadow:0 5px 24px rgba(32,12,36,.07)!important}
body.hexfashion .navbar-area .nav-container .navbar-collapse .navbar-nav li a{font-weight:650!important;color:#29232d!important}
body.hexfashion .navbar-area .nav-container .navbar-collapse .navbar-nav li a:hover{color:var(--lux-red)!important}
body.hexfashion .nav-right-content .icon-part{border-radius:10px!important;transition:.2s!important}
body.hexfashion .nav-right-content .icon-part:hover{background:#fff0f2!important;color:var(--lux-red)!important}

@media(max-width:991px){
body.hexfashion .collection-wrapper-contents-title,body.hexfashion .deal-content-title{font-size:29px!important}
body.hexfashion .deal-content{padding:30px!important}
body.hexfashion .global-card-thumb{min-height:190px!important}
body.hexfashion .global-card-thumb img{max-height:170px!important}
}
`;
document.head.appendChild(style);
})();

(function(){
  function syncHeroModels(){
    document.querySelectorAll('.banner-content-wrapper .slick-slide .banner-image-thumb').forEach(function(box){
      var slide=box.closest('.slick-slide');
      box.style.setProperty('visibility',slide&&slide.classList.contains('slick-current')?'visible':'hidden','important');
      box.style.setProperty('opacity',slide&&slide.classList.contains('slick-current')?'1':'0','important');
      box.style.setProperty('pointer-events','none','important');
    });
  }
  window.addEventListener('load',syncHeroModels);
  document.addEventListener('DOMContentLoaded',syncHeroModels);
  setTimeout(syncHeroModels,100);
  setTimeout(syncHeroModels,1000);
  new MutationObserver(syncHeroModels).observe(document.body,{subtree:true,attributes:true,attributeFilter:['class']});
})();

(function(){
  function fitHeroModels(){
    document.querySelectorAll('.banner-image-thumb.after-shape-0, .banner-image-thumb.after-shape-1').forEach(function(box){
      var hero=box.closest('.banner-content-wrapper');
      var heroHeight=hero?hero.getBoundingClientRect().height:780;
      var cap=window.innerWidth>=1400?700:560;
      var modelHeight=Math.min(cap,Math.round(heroHeight*0.92));
      if(modelHeight<280) modelHeight=280;
      box.style.setProperty('width',Math.round(modelHeight*0.86)+'px','important');
      box.style.setProperty('max-width','none','important');
      box.style.setProperty('height',modelHeight+'px','important');
      box.style.setProperty('right',window.innerWidth>=1400?'30px':'12px','important');
      box.style.setProperty('top','auto','important');
      box.style.setProperty('bottom','0','important');
      box.style.setProperty('transform','none','important');
      box.style.setProperty('overflow','visible','important');
      var img=box.querySelector('img');
      if(img){
        img.style.setProperty('width','auto','important');
        img.style.setProperty('height','100%','important');
        img.style.setProperty('max-width','none','important');
        img.style.setProperty('position','relative','important');
        img.style.setProperty('left','50%','important');
        img.style.setProperty('transform','translateX(-50%)','important');
        img.style.setProperty('float','none','important');
      }
    });
  }
  window.addEventListener('load',fitHeroModels);
  window.addEventListener('resize',fitHeroModels);
  document.addEventListener('DOMContentLoaded',fitHeroModels);
  setTimeout(fitHeroModels,100);
  setTimeout(fitHeroModels,1000);
  new MutationObserver(fitHeroModels).observe(document.body,{subtree:true,attributes:true,attributeFilter:['class']});
})();