<?php
include 'db.php';
$cats   = $conn->query("SELECT * FROM categories ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
$prods  = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$addons = $conn->query("SELECT * FROM addons ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>kapeh.anne | Menu</title>
<style>
  :root { --brown:#4a2511; --mid:#8b6542; --cream:#f5f0e8; --peach:#fbdcc0; --line:#e6ddd0; }
  * { box-sizing:border-box; }
  html { scroll-behavior:smooth; }
  body { margin:0; font-family:'Segoe UI',Helvetica,Arial,sans-serif; background:#fff; color:#1e1409; padding-bottom:90px; }
  button, select, input { font-family:inherit; }

  nav { position:sticky; top:0; z-index:30; background:#fff; border-bottom:1px solid var(--line); display:flex; align-items:center; justify-content:space-between; padding:8px 28px; }
  nav img { height:52px; display:block; }
  .nav-right { display:flex; align-items:center; gap:14px; }
  #lang { border:1px solid var(--line); border-radius:30px; padding:9px 14px; font-size:14px; background:#fff; color:var(--brown); cursor:pointer; }
  .cart-btn { background:var(--brown); color:#fff; border:none; border-radius:30px; padding:10px 20px; font-weight:600; cursor:pointer; font-size:14px; }
  .cart-btn .badge { background:var(--peach); color:var(--brown); border-radius:50%; padding:1px 7px; margin-left:6px; font-size:12px; }

  .hero { background:var(--brown); color:#fff; padding:34px 28px; }
  .hero-in { max-width:1180px; margin:auto; display:flex; align-items:center; justify-content:space-between; gap:20px; }
  .hero h1 { margin:0; font-size:44px; letter-spacing:-1px; }
  .hero p { margin:6px 0 0; color:var(--peach); font-size:16px; }
  .hero .big { font-size:80px; }

  .wrap { max-width:1180px; margin:auto; padding:30px 28px; display:flex; gap:40px; align-items:flex-start; }
  #side { width:230px; position:sticky; top:90px; flex-shrink:0; }
  #side h4 { margin:0 0 14px; font-size:13px; text-transform:uppercase; letter-spacing:1.5px; color:var(--mid); }
  #side button { display:block; width:100%; text-align:left; background:none; border:none; border-left:4px solid transparent; padding:10px 14px; font-size:16px; color:#3a2a1c; cursor:pointer; }
  #side button:hover { background:var(--cream); }
  #side button.active { border-left-color:var(--brown); font-weight:700; color:var(--brown); background:var(--cream); }
  #content { flex:1; min-width:0; }
  #content h2 { margin:0 0 6px; font-size:28px; color:var(--brown); }
  #content .sub { margin:0 0 26px; color:#8a7761; font-size:14px; }

  #menu { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:30px 18px; }
  .item { text-align:center; cursor:pointer; }
  .circle { width:130px; height:130px; margin:0 auto 12px; border-radius:50%; background:radial-gradient(circle at 30% 25%, #fff 0%, var(--peach) 55%, #e8c3a0 100%); display:flex; align-items:center; justify-content:center; font-size:58px; transition:.2s; box-shadow:0 4px 10px rgba(74,37,17,.15); }
  .item.soldout { cursor:not-allowed; opacity:.5; }
  .item.soldout:hover .circle { transform:none; box-shadow:none; }
  .item .soldtag { display:inline-block; margin-top:4px; background:#eee; color:#777; font-size:11px; font-weight:700; padding:2px 10px; border-radius:20px; }
  .item:hover .circle { transform:scale(1.07); box-shadow:0 8px 18px rgba(74,37,17,.25); }
  .item h3 { margin:0; font-size:15px; font-weight:600; line-height:1.3; }
  .item .price { display:block; margin-top:4px; color:var(--mid); font-weight:700; font-size:14px; }
  .item .desc { display:block; font-size:12px; color:#9a8672; margin-top:2px; }

  .overlay { position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:60; display:flex; align-items:center; justify-content:center; padding:16px; }
  .hidden { display:none !important; }
  .sheet { background:#fff; width:100%; max-width:460px; max-height:92vh; overflow-y:auto; border-radius:20px; }
  .sheet-top { background:var(--cream); text-align:center; padding:26px 20px 18px; position:relative; border-radius:20px 20px 0 0; }
  .sheet-top .circle { width:120px; height:120px; font-size:54px; margin-bottom:10px; }
  .sheet-top h2 { margin:0; color:var(--brown); }
  .sheet-top p { margin:6px 0 0; font-size:13px; color:#7a6552; }
  .close { position:absolute; top:12px; right:14px; background:#fff; border:none; width:34px; height:34px; border-radius:50%; font-size:18px; cursor:pointer; }
  .sheet-body { padding:18px 22px 22px; }
  .sheet-body h5 { margin:16px 0 8px; font-size:13px; text-transform:uppercase; letter-spacing:1px; color:var(--mid); }
  .chips { display:flex; flex-wrap:wrap; gap:8px; }
  .chip { border:2px solid var(--line); background:#fff; padding:8px 14px; border-radius:30px; cursor:pointer; font-size:14px; }
  .chip.sel { border-color:var(--brown); background:var(--brown); color:#fff; }
  .addon { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid var(--line); font-size:15px; cursor:pointer; }
  .addon input { accent-color:var(--brown); width:18px; height:18px; margin-right:10px; }
  .qty { display:flex; align-items:center; justify-content:center; gap:22px; margin:20px 0 6px; }
  .qty button { width:40px; height:40px; border-radius:50%; border:2px solid var(--brown); background:#fff; color:var(--brown); font-size:22px; cursor:pointer; }
  .qty b { font-size:22px; min-width:30px; text-align:center; }
  .btn { width:100%; padding:14px; border:none; border-radius:30px; background:var(--brown); color:#fff; font-size:16px; font-weight:700; cursor:pointer; margin-top:12px; }
  .btn:hover { background:#34190b; }

  #bar { position:fixed; left:0; right:0; bottom:0; z-index:40; background:#fff; border-top:1px solid var(--line); box-shadow:0 -4px 14px rgba(0,0,0,.08); padding:14px 28px; display:flex; justify-content:space-between; align-items:center; }
  #bar .info { font-size:15px; } #bar .info b { font-size:20px; color:var(--brown); }
  #bar button { background:var(--brown); color:#fff; border:none; border-radius:30px; padding:12px 30px; font-weight:700; font-size:15px; cursor:pointer; }

  #drawer { position:fixed; top:0; right:0; bottom:0; width:100%; max-width:400px; background:#fff; z-index:70; display:flex; flex-direction:column; box-shadow:-6px 0 24px rgba(0,0,0,.25); }
  .d-head { display:flex; justify-content:space-between; align-items:center; padding:18px 22px; border-bottom:1px solid var(--line); }
  .d-head h2 { margin:0; color:var(--brown); }
  .d-head button { background:none; border:none; font-size:24px; cursor:pointer; }
  #cart_items { flex:1; overflow-y:auto; padding:6px 22px; }
  .line { display:flex; justify-content:space-between; gap:10px; padding:14px 0; border-bottom:1px solid var(--line); font-size:15px; }
  .line small { display:block; color:#8a7761; margin-top:2px; }
  .line .x { background:none; border:none; color:#b00020; cursor:pointer; font-size:13px; padding:0; margin-top:4px; display:block; }
  .empty { text-align:center; color:#9a8672; padding:50px 0; }
  .d-foot { padding:18px 22px; border-top:1px solid var(--line); background:var(--cream); }
  .d-foot .total { display:flex; justify-content:space-between; font-size:20px; font-weight:700; margin-bottom:12px; color:var(--brown); }
  .d-foot input { width:100%; padding:12px; border:1px solid #cdbfae; border-radius:10px; font-size:15px; }

  @media (max-width:800px) {
    .wrap { flex-direction:column; gap:10px; padding:16px; }
    #side { width:100%; position:static; display:flex; overflow-x:auto; gap:6px; }
    #side h4 { display:none; }
    #side button { width:auto; white-space:nowrap; border-left:none; border-bottom:3px solid transparent; }
    #side button.active { border-bottom-color:var(--brown); }
    .hero h1 { font-size:30px; } .hero .big { font-size:50px; }
    nav, #bar { padding-left:16px; padding-right:16px; }
    nav img { height:42px; }
  }
</style>
</head>
<body>

<nav>
  <img src="images/logo.png" alt="kapeh.anne">
  <div class="nav-right">
    <select id="lang" onchange="setLang(this.value)" aria-label="Language"></select>
    <button class="cart-btn" onclick="openDrawer()">🛒 <span data-i18n="cart">Cart</span> <span class="badge" id="nav_count">0</span></button>
  </div>
</nav>

<section class="hero">
  <div class="hero-in">
    <div>
      <h1 data-i18n="menu">Menu</h1>
      <p data-i18n="tagline">Freshly brewed, made with love. Order now! ☕</p>
    </div>
    <div class="big">☕</div>
  </div>
</section>

<div class="wrap">
  <aside id="side">
    <h4 data-i18n="categories">Categories</h4>
    <?php foreach ($cats as $c): ?>
      <button data-cat="<?= $c['id'] ?>" data-name="<?= htmlspecialchars($c['name']) ?>" onclick="showCat(<?= $c['id'] ?>)"><?= htmlspecialchars($c['name']) ?></button>
    <?php endforeach; ?>
  </aside>

  <section id="content">
    <h2 id="cat_title"></h2>
    <p class="sub" data-i18n="hint">Tap an item to customize it and add it to your cart.</p>
    <div id="menu">
      <?php foreach ($prods as $p): ?>
        <?php $sold = isset($p['available']) && !(int)$p['available']; ?>
        <div class="item<?= $sold ? ' soldout' : '' ?>" data-cat="<?= $p['category_id'] ?>"<?= $sold ? '' : ' onclick="openModal(' . (int)$p['id'] . ')"' ?>>
          <div class="circle" data-icon="<?= $p['id'] ?>"></div>
          <h3><?= htmlspecialchars($p['name']) ?></h3>
          <span class="price">₱<?= number_format($p['price'], 2) ?></span>
          <?php if ($sold): ?><span class="soldtag">Sold out</span><?php endif; ?>
          <?php if (!empty($p['description'])): ?>
            <span class="desc" data-desc="<?= htmlspecialchars($p['description']) ?>"><?= htmlspecialchars($p['description']) ?></span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<div id="bar">
  <div class="info"><span id="bar_count"></span> &nbsp;•&nbsp; <b id="bar_total">₱0.00</b></div>
  <button onclick="openDrawer()" data-i18n="viewCart">View Cart</button>
</div>

<div id="modal" class="overlay hidden" onclick="if(event.target===this)closeModal()">
  <div class="sheet">
    <div class="sheet-top">
      <button class="close" onclick="closeModal()">✕</button>
      <div class="circle" id="m_icon"></div>
      <h2 id="m_name"></h2>
      <p id="m_desc"></p>
    </div>
    <div class="sheet-body">
      <div id="m_opt_wrap"><h5 data-i18n="flavor">Flavor</h5><div class="chips" id="m_opt"></div></div>
      <div id="m_addon_wrap"><h5 data-i18n="addons">Add-ons</h5><div id="m_addons"></div></div>
      <div class="qty">
        <button onclick="chgQty(-1)">−</button><b id="m_qty">1</b><button onclick="chgQty(1)">+</button>
      </div>
      <button class="btn" id="m_btn" onclick="addToCart()"></button>
    </div>
  </div>
</div>

<div id="drawer_bg" class="overlay hidden" style="justify-content:flex-end;padding:0" onclick="if(event.target===this)closeDrawer()">
  <div id="drawer">
    <div class="d-head"><h2 data-i18n="yourCart">Your Cart</h2><button onclick="closeDrawer()">✕</button></div>
    <div id="cart_items"></div>
    <div class="d-foot">
      <div class="total"><span data-i18n="total">Total</span><span id="cart_total">₱0.00</span></div>
      <div class="chips" style="margin-bottom:10px">
        <button type="button" id="ot_dine" class="chip sel" onclick="setType('dine_in')" data-i18n="dineIn">Dine-in</button>
        <button type="button" id="ot_pick" class="chip" onclick="setType('pickup')" data-i18n="pickup">Pickup</button>
      </div>
      <input type="text" id="customer_name" data-i18n-ph="namePh" placeholder="Your name" maxlength="100">
      <input type="text" id="table_no" data-i18n-ph="tablePh" placeholder="Table number" maxlength="10" style="margin-top:8px">
      <input type="tel" id="phone" data-i18n-ph="phonePh" placeholder="Phone number" maxlength="20" style="margin-top:8px;display:none">
      <button class="btn" onclick="checkout()" data-i18n="placeOrder">Place Order</button>
    </div>
  </div>
</div>

<script>
const products = <?= json_encode($prods) ?>;
const addons   = <?= json_encode($addons) ?>;
const cats     = <?= json_encode($cats) ?>;

/* ===== TRANSLATIONS ===== */
const LANGS = { en:'English', fil:'Filipino', es:'Español', ko:'한국어', ja:'日本語', zh:'中文' };
const I18N = {
  en: { ui: {
    menu:'Menu', tagline:'Freshly brewed, made with love. Order now! ☕',
    hint:'Tap an item to customize it and add it to your cart.',
    categories:'Categories', cart:'Cart', yourCart:'Your Cart', total:'Total',
    countOne:'{n} item', countMany:'{n} items', viewCart:'View Cart',
    flavor:'Flavor', addons:'Add-ons', addToCart:'Add to Cart', remove:'Remove',
    emptyTitle:'Your cart is empty ☕', emptyHint:'Pick something from the menu!',
    namePh:'Your name', placeOrder:'Place Order', free:'Free', pcs:'pcs',
    errEmpty:'Your cart is empty.', errName:'Please enter your name.',
    thanks:'Thank you, {name}! Order #{id} has been placed. Total: {total}',
    dineIn:'Dine-in', pickup:'Pickup', tablePh:'Table number', phonePh:'Phone number (e.g. 09171234567)', errTable:'Please enter your table number.', errPhone:'Please enter a valid phone number.',
    error:'Something went wrong: ' }, cat:{}, addon:{}, desc:{} },

  fil: { ui: {
    menu:'Menu', tagline:'Bagong timpla, gawa nang may pagmamahal. Umorder na! ☕',
    hint:'I-tap ang item para i-customize at idagdag sa cart.',
    categories:'Mga Kategorya', cart:'Cart', yourCart:'Iyong Cart', total:'Kabuuan',
    countOne:'{n} item', countMany:'{n} items', viewCart:'Tingnan ang Cart',
    flavor:'Flavor', addons:'Add-ons', addToCart:'Idagdag sa Cart', remove:'Alisin',
    emptyTitle:'Walang laman ang cart mo ☕', emptyHint:'Pumili ng gusto mo sa menu!',
    namePh:'Pangalan mo', placeOrder:'I-place ang Order', free:'Libre', pcs:' pcs',
    errEmpty:'Walang laman ang cart mo.', errName:'Pakilagay ang pangalan mo.',
    thanks:'Salamat, {name}! Na-place na ang Order #{id}. Kabuuan: {total}',
    dineIn:'Kakain dito', pickup:'Pickup', tablePh:'Numero ng mesa', phonePh:'Phone number (hal. 09171234567)', errTable:'Pakilagay ang numero ng mesa.', errPhone:'Pakilagay ang tamang phone number.',
    error:'May naganap na error: ' },
    cat:{ 'Espresso Based':'Espresso-Based', 'Milk Based':'Milk-Based', 'Fruit Tea w/ Jelly':'Fruit Tea na may Jelly', 'Snacks':'Meryenda' },
    addon:{ 'Cinnamon':'Kanela', 'Sub Oatmilk (Oatside)':'Palit Oat Milk (Oatside)' },
    desc:{ 'Choose your flavor':'Piliin ang flavor mo',
      'Available flavors: Plain Salted, Cheese, Sour Cream':'Mga available na flavor: Plain Salted, Cheese, Sour Cream',
      '12pcs real and thick cheese':'12 pcs na tunay at makapal na keso',
      '30pcs real and thick cheese':'30 pcs na tunay at makapal na keso',
      '6pcs chicken nuggets':'6 pcs na chicken nuggets' } },

  es: { ui: {
    menu:'Menú', tagline:'Recién hecho, con mucho cariño. ¡Pide ahora! ☕',
    hint:'Toca un artículo para personalizarlo y añadirlo al carrito.',
    categories:'Categorías', cart:'Carrito', yourCart:'Tu carrito', total:'Total',
    countOne:'{n} artículo', countMany:'{n} artículos', viewCart:'Ver carrito',
    flavor:'Sabor', addons:'Extras', addToCart:'Añadir al carrito', remove:'Quitar',
    emptyTitle:'Tu carrito está vacío ☕', emptyHint:'¡Elige algo del menú!',
    namePh:'Tu nombre', placeOrder:'Realizar pedido', free:'Gratis', pcs:' pzs',
    errEmpty:'Tu carrito está vacío.', errName:'Por favor, ingresa tu nombre.',
    thanks:'¡Gracias, {name}! Pedido n.º {id} realizado. Total: {total}',
    dineIn:'Para comer aquí', pickup:'Para recoger', tablePh:'Número de mesa', phonePh:'Teléfono', errTable:'Ingresa tu número de mesa.', errPhone:'Ingresa un teléfono válido.',
    error:'Ocurrió un error: ' },
    cat:{ 'Espresso Based':'Base de espresso', 'Milk Based':'Base de leche', 'Fruit Tea w/ Jelly':'Té de frutas con gelatina', 'Snacks':'Bocadillos', 'Fruit Soda':'Soda de frutas' },
    addon:{ 'Cinnamon':'Canela', 'Rainbow Jelly':'Gelatina arcoíris', 'Oreo Crumbs':'Migas de Oreo', 'Syrup/Sauce':'Sirope/Salsa', 'Espresso Shot':'Shot de espresso', 'Sub Oatmilk (Oatside)':'Cambiar a leche de avena (Oatside)' },
    desc:{ 'Choose your flavor':'Elige tu sabor',
      'Available flavors: Plain Salted, Cheese, Sour Cream':'Sabores disponibles: sal natural, queso, crema agria',
      '12pcs real and thick cheese':'12 pzs de queso auténtico y grueso',
      '30pcs real and thick cheese':'30 pzs de queso auténtico y grueso',
      '6pcs chicken nuggets':'6 pzs de nuggets de pollo' } },

  ko: { ui: {
    menu:'메뉴', tagline:'갓 내린 커피, 정성을 가득 담아. 지금 주문하세요! ☕',
    hint:'항목을 눌러 옵션을 선택하고 장바구니에 담으세요.',
    categories:'카테고리', cart:'장바구니', yourCart:'내 장바구니', total:'합계',
    countOne:'{n}개', countMany:'{n}개', viewCart:'장바구니 보기',
    flavor:'맛', addons:'추가 옵션', addToCart:'장바구니에 담기', remove:'삭제',
    emptyTitle:'장바구니가 비어 있습니다 ☕', emptyHint:'메뉴에서 원하는 상품을 선택하세요!',
    namePh:'이름', placeOrder:'주문하기', free:'무료', pcs:'개',
    errEmpty:'장바구니가 비어 있습니다.', errName:'이름을 입력해 주세요.',
    thanks:'{name}님, 감사합니다! 주문 #{id}이(가) 접수되었습니다. 합계: {total}',
    dineIn:'매장 식사', pickup:'포장', tablePh:'테이블 번호', phonePh:'전화번호', errTable:'테이블 번호를 입력해 주세요.', errPhone:'올바른 전화번호를 입력해 주세요.',
    error:'오류가 발생했습니다: ' },
    cat:{ 'Espresso Based':'에스프레소', 'Milk Based':'밀크 베이스', 'Matcha':'말차', 'Fruit Tea w/ Jelly':'과일 티 & 젤리', 'Snacks':'스낵', 'Fruit Soda':'과일 소다' },
    addon:{ 'Cinnamon':'계피', 'Rainbow Jelly':'레인보우 젤리', 'Oreo Crumbs':'오레오 크럼블', 'Syrup/Sauce':'시럽/소스', 'Espresso Shot':'에스프레소 샷', 'Sub Oatmilk (Oatside)':'오트밀크 변경 (Oatside)' },
    desc:{ 'Choose your flavor':'맛을 선택하세요',
      'Available flavors: Plain Salted, Cheese, Sour Cream':'선택 가능한 맛: 플레인 솔트, 치즈, 사워크림',
      '12pcs real and thick cheese':'진짜 두툼한 치즈 12개',
      '30pcs real and thick cheese':'진짜 두툼한 치즈 30개',
      '6pcs chicken nuggets':'치킨 너겟 6개' } },

  ja: { ui: {
    menu:'メニュー', tagline:'淹れたてをお届け。心を込めてお作りします。ご注文はこちら ☕',
    hint:'商品をタップしてカスタマイズし、カートに追加してください。',
    categories:'カテゴリー', cart:'カート', yourCart:'カートの中身', total:'合計',
    countOne:'{n}点', countMany:'{n}点', viewCart:'カートを見る',
    flavor:'フレーバー', addons:'トッピング', addToCart:'カートに追加', remove:'削除',
    emptyTitle:'カートは空です ☕', emptyHint:'メニューからお選びください！',
    namePh:'お名前', placeOrder:'注文する', free:'無料', pcs:'個',
    errEmpty:'カートが空です。', errName:'お名前を入力してください。',
    thanks:'{name}様、ありがとうございます！注文番号 #{id} を受け付けました。合計：{total}',
    dineIn:'店内', pickup:'お持ち帰り', tablePh:'テーブル番号', phonePh:'電話番号', errTable:'テーブル番号を入力してください。', errPhone:'正しい電話番号を入力してください。',
    error:'エラーが発生しました：' },
    cat:{ 'Espresso Based':'エスプレッソ系', 'Milk Based':'ミルク系', 'Matcha':'抹茶', 'Fruit Tea w/ Jelly':'フルーツティー（ゼリー入り）', 'Snacks':'スナック', 'Fruit Soda':'フルーツソーダ' },
    addon:{ 'Cinnamon':'シナモン', 'Rainbow Jelly':'レインボーゼリー', 'Oreo Crumbs':'オレオクランブル', 'Syrup/Sauce':'シロップ／ソース', 'Espresso Shot':'エスプレッソショット', 'Sub Oatmilk (Oatside)':'オーツミルクに変更（Oatside）' },
    desc:{ 'Choose your flavor':'フレーバーをお選びください',
      'Available flavors: Plain Salted, Cheese, Sour Cream':'選べるフレーバー：プレーンソルト、チーズ、サワークリーム',
      '12pcs real and thick cheese':'本物の厚切りチーズ12個',
      '30pcs real and thick cheese':'本物の厚切りチーズ30個',
      '6pcs chicken nuggets':'チキンナゲット6個' } },

  zh: { ui: {
    menu:'菜单', tagline:'现磨现做，用心制作。立即下单！☕',
    hint:'点击商品进行定制并加入购物车。',
    categories:'分类', cart:'购物车', yourCart:'我的购物车', total:'合计',
    countOne:'{n} 件', countMany:'{n} 件', viewCart:'查看购物车',
    flavor:'口味', addons:'加料', addToCart:'加入购物车', remove:'移除',
    emptyTitle:'购物车是空的 ☕', emptyHint:'快从菜单中挑选吧！',
    namePh:'您的姓名', placeOrder:'提交订单', free:'免费', pcs:'个',
    errEmpty:'购物车是空的。', errName:'请输入您的姓名。',
    thanks:'谢谢，{name}！订单 #{id} 已提交。合计：{total}',
    dineIn:'堂食', pickup:'自取', tablePh:'桌号', phonePh:'手机号码', errTable:'请输入桌号。', errPhone:'请输入有效的手机号码。',
    error:'发生错误：' },
    cat:{ 'Espresso Based':'浓缩咖啡类', 'Milk Based':'牛奶类', 'Matcha':'抹茶', 'Fruit Tea w/ Jelly':'水果茶（含果冻）', 'Snacks':'小食', 'Fruit Soda':'水果苏打' },
    addon:{ 'Cinnamon':'肉桂', 'Rainbow Jelly':'彩虹果冻', 'Oreo Crumbs':'奥利奥碎', 'Syrup/Sauce':'糖浆/酱料', 'Espresso Shot':'浓缩咖啡加份', 'Sub Oatmilk (Oatside)':'换燕麦奶（Oatside）' },
    desc:{ 'Choose your flavor':'请选择口味',
      'Available flavors: Plain Salted, Cheese, Sour Cream':'可选口味：原味海盐、芝士、酸奶油',
      '12pcs real and thick cheese':'12根真材实料浓郁芝士条',
      '30pcs real and thick cheese':'30根真材实料浓郁芝士条',
      '6pcs chicken nuggets':'6块鸡块' } }
};

let lang = 'en';
try { const saved = localStorage.getItem('kapeh_lang'); if (saved && I18N[saved]) lang = saved; } catch (e) {}

const $ = id => document.getElementById(id);
const peso = n => '₱' + Number(n).toFixed(2);
const T = k => (I18N[lang].ui[k] ?? I18N.en.ui[k]);
const tCat = n => I18N[lang].cat[n] ?? n;
const tAdd = n => I18N[lang].addon[n] ?? n;
const tDesc = d => {
  if (!d) return '';
  const r = I18N[lang].desc[d] ?? d;
  return r.replace(/(\d+)pcs/g, '$1' + T('pcs'));
};
const fmt = (s, o) => s.replace(/\{(\w+)\}/g, (_, k) => o[k]);
const countText = n => fmt(n === 1 ? T('countOne') : T('countMany'), { n });

/* ===== STATE ===== */
let cart = [], current = null, qty = 1, chosenOpt = '', currentCat = null;

const catIcon = {1:'☕', 2:'🥛', 3:'🍵', 4:'🍹', 5:'🍟', 6:'🥤'};
function iconFor(p) {
  const n = p.name.toLowerCase();
  if (n.includes('cheese sticks')) return '🧀';
  if (n.includes('nugget')) return '🍗';
  if (n.includes('combo')) return '🍱';
  if (n.includes('oreo')) return '🍪';
  if (n.includes('iced')) return '🧊';
  return catIcon[p.category_id] || '☕';
}
document.querySelectorAll('[data-icon]').forEach(el => {
  el.textContent = iconFor(products.find(p => p.id == el.dataset.icon));
});

/* ===== LANGUAGE ===== */
$('lang').innerHTML = Object.entries(LANGS).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');

function setLang(l) {
  lang = l;
  try { localStorage.setItem('kapeh_lang', l); } catch (e) {}
  applyLang();
}
function applyLang() {
  document.documentElement.lang = lang;
  $('lang').value = lang;
  document.title = 'kapeh.anne | ' + T('menu');
  document.querySelectorAll('[data-i18n]').forEach(el => el.textContent = T(el.dataset.i18n));
  document.querySelectorAll('[data-i18n-ph]').forEach(el => el.placeholder = T(el.dataset.i18nPh));
  document.querySelectorAll('#side button').forEach(b => b.textContent = tCat(b.dataset.name));
  document.querySelectorAll('[data-desc]').forEach(el => el.textContent = tDesc(el.dataset.desc));
  if (currentCat) $('cat_title').textContent = tCat(cats.find(c => c.id == currentCat).name);
  renderCart();
}

/* ===== MENU ===== */
function showCat(id) {
  currentCat = id;
  document.querySelectorAll('.item').forEach(c => c.style.display = (c.dataset.cat == id) ? 'block' : 'none');
  document.querySelectorAll('#side button').forEach(b => b.classList.toggle('active', b.dataset.cat == id));
  $('cat_title').textContent = tCat(cats.find(c => c.id == id).name);
}

/* ===== PRODUCT MODAL ===== */
function openModal(id) {
  current = products.find(p => p.id == id);
  const cat = cats.find(c => c.id == current.category_id);
  qty = 1; chosenOpt = '';
  $('m_qty').textContent = 1;
  $('m_icon').textContent = iconFor(current);
  $('m_name').textContent = current.name;
  $('m_desc').textContent = tDesc(current.description);

  if (current.options) {
    const opts = current.options.split(',');
    chosenOpt = opts[0];
    $('m_opt').innerHTML = opts.map((o, i) =>
      `<button class="chip ${i === 0 ? 'sel' : ''}" data-val="${o}" onclick="pickOpt(this)">${o}</button>`).join('');
    $('m_opt_wrap').classList.remove('hidden');
  } else {
    $('m_opt_wrap').classList.add('hidden');
  }

  if (cat.has_addons == 1) {
    $('m_addons').innerHTML = addons.map(a => `
      <label class="addon">
        <span><input type="checkbox" value="${a.id}" data-price="${a.price}" data-name="${a.name}" onchange="updateModalTotal()">${tAdd(a.name)}</span>
        <span>${a.price > 0 ? '+' + peso(a.price) : T('free')}</span>
      </label>`).join('');
    $('m_addon_wrap').classList.remove('hidden');
  } else {
    $('m_addons').innerHTML = '';
    $('m_addon_wrap').classList.add('hidden');
  }
  updateModalTotal();
  $('modal').classList.remove('hidden');
}
function closeModal() { $('modal').classList.add('hidden'); }
function pickOpt(btn) {
  chosenOpt = btn.dataset.val;
  document.querySelectorAll('#m_opt .chip').forEach(c => c.classList.remove('sel'));
  btn.classList.add('sel');
}
function chgQty(d) { qty = Math.max(1, qty + d); $('m_qty').textContent = qty; updateModalTotal(); }
function selectedAddons() { return [...document.querySelectorAll('#m_addons input:checked')]; }
function updateModalTotal() {
  const extra = selectedAddons().reduce((s, a) => s + Number(a.dataset.price), 0);
  $('m_btn').textContent = T('addToCart') + ' — ' + peso((Number(current.price) + extra) * qty);
}
function addToCart() {
  const sel = selectedAddons();
  const extra = sel.reduce((s, a) => s + Number(a.dataset.price), 0);
  cart.push({
    product_id: current.id, name: current.name,
    option: current.options ? chosenOpt : '',
    addon_ids: sel.map(a => Number(a.value)),
    addon_names: sel.map(a => a.dataset.name),   // stored in English, translated when displayed
    quantity: qty, unit: Number(current.price) + extra
  });
  closeModal();
  renderCart();
}

/* ===== CART ===== */
function removeItem(i) { cart.splice(i, 1); renderCart(); }
function openDrawer() { $('drawer_bg').classList.remove('hidden'); }
function closeDrawer() { $('drawer_bg').classList.add('hidden'); }

function renderCart() {
  const count = cart.reduce((s, it) => s + it.quantity, 0);
  const total = cart.reduce((s, it) => s + it.unit * it.quantity, 0);
  $('nav_count').textContent = count;
  $('bar_count').textContent = countText(count);
  $('bar_total').textContent = peso(total);
  $('cart_total').textContent = peso(total);
  if (!cart.length) {
    $('cart_items').innerHTML = `<div class="empty">${T('emptyTitle')}<br>${T('emptyHint')}</div>`;
    return;
  }
  $('cart_items').innerHTML = cart.map((it, i) => `
    <div class="line">
      <div>
        <b>${it.quantity}x ${it.name}</b>
        <small>${[it.option, ...it.addon_names.map(tAdd)].filter(Boolean).join(', ')}</small>
        <button class="x" onclick="removeItem(${i})">${T('remove')}</button>
      </div>
      <div><b>${peso(it.unit * it.quantity)}</b></div>
    </div>`).join('');
}

let orderType = 'dine_in';
function setType(t) {
  orderType = t;
  $('ot_dine').classList.toggle('sel', t === 'dine_in');
  $('ot_pick').classList.toggle('sel', t === 'pickup');
  $('table_no').style.display = (t === 'dine_in') ? '' : 'none';
  $('phone').style.display    = (t === 'pickup')  ? '' : 'none';
}

async function checkout() {
  const name  = $('customer_name').value.trim();
  const table = $('table_no').value.trim();
  const phone = $('phone').value.trim();
  if (!cart.length) return alert(T('errEmpty'));
  if (!name) return alert(T('errName'));
  if (orderType === 'dine_in' && !table) return alert(T('errTable'));
  if (orderType === 'pickup' && !/^[0-9+\-\s()]{7,20}$/.test(phone)) return alert(T('errPhone'));
  try {
    const res = await fetch('order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        customer_name: name,
        order_type: orderType,
        table_no: orderType === 'dine_in' ? table : '',
        phone: orderType === 'pickup' ? phone : '',
        items: cart.map(it => ({ product_id: it.product_id, option: it.option, addon_ids: it.addon_ids, quantity: it.quantity }))
      })
    });
    const data = await res.json();
    if (data.ok) {
      alert(fmt(T('thanks'), { name: name, id: data.order_id, total: peso(data.total) }));
      cart = []; $('customer_name').value = ''; $('table_no').value = ''; $('phone').value = '';
      renderCart(); closeDrawer();
      location.href = 'track.php?id=' + data.order_id + '&k=' + encodeURIComponent(data.token);
    } else {
      alert(T('error') + data.error);
    }
  } catch (e) {
    alert(T('error') + e.message);
  }
}

showCat(cats[0].id);
applyLang();
</script>
</body>
</html>