<div class="offcanvas-overlay"></div>
<div id="offcanvas-mobile-menu" class="offcanvas theme1 offcanvas-mobile-menu">
    <div class="inner">
        <div class="border-bottom mb-4 pb-4 text-right">
            <button class="offcanvas-close">×</button>
        </div>
        <nav class="offcanvas-menu">
            <ul>
                <li><a href="/home2">Home</a></li>
                 <li><a href="/a-empresa">A Empresa</a></li>
                <li><a href="#"><span class="menu-text">Produtos</span></a>
                    <ul class="offcanvas-submenu">
                        <?php
                        foreach ($listaCategorias as $listaCategoria) {
                            echo '<li><a href="/categoria/' . $listaCategoria['codCategoria'] . '/' . ClassUtils::NormalizaUrl($listaCategoria['descricao']) . '">' . $listaCategoria['descricao'] . '</a></li>';
                        }
                        ?>
                    </ul>
                </li>
               <li><a href="/troca-devolucao-e-arrependimento">Trocas e Devoluções</a></li>
                <li><a href="/garantia">Garantia</a></li>
                   <li> <a href="/" target="_blank">Varejo</a></li>
                   
                   <li> <a href="/carrinho">Carrinho</a></li>
                   <li><a href="/contato">Fale Conosco</a></li>
            </ul>
        </nav>
        <div class="offcanvas-social py-30">
            <ul>
                <li>
                    <a href="https://www.facebook.com/Distribuidora-Doca-103516368608809/" target="_blank"><i class="icon-social-facebook"></i></a>
                </li>
                  <li><a href="https://www.instagram.com/lojadocaoficial/" target="_blank"><i class="icon-social-instagram"></i></a></li>
            </ul>
        </div>
    </div>
</div>
<div id="offcanvas-cart" class="offcanvas offcanvas-cart theme1" style="overflow-y: auto;">
    <div class="inner">
        <div class="head d-flex flex-wrap justify-content-between">
            <span class="title">Carrinho</span>
            <button class="offcanvas-close">×</button>
        </div>
        <div id="resultCarrinhoCompras"></div>
    </div>
</div>
<header>
    <div class="header-top theme1 bg-dark py-15">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-7 order-last order-md-first">
                    <div class="static-info text-center text-md-left">
                        <p class="text-white"><b>Bem-vindo,
                                    <?php
                                    if(!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente'])){
                                        echo $_SESSION['INFOUSUARIO']['cliente']['nome'] . ' ' . $_SESSION['INFOUSUARIO']['cliente']['sobrenome'] . '!';
                                    } else {
                                        echo '<a href="/login">cadastre-se para fazer pedidos</a>';
                                    }
                                    ?>
                                    </b></p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-5">
                    <nav class="navbar-top pb-2 pb-md-0 position-relative">
                        <ul class="d-flex justify-content-center justify-content-md-end align-items-center">
                          <li>
                            <a href="https://www.facebook.com/distribuidoradoca" target="_blank"><i class="fab fa-facebook"></i></a>
                         </li>
                           <li><a href="https://www.instagram.com/lojadocaoficial/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li>
                                <?php if(!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente'])) { ?>
                                <a href="#" id="dropdown1" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">Área do Cliente <i class="ion ion-ios-arrow-down"></i></a>
                                <ul class="topnav-submenu dropdown-menu" aria-labelledby="dropdown1">
                                    <li><a href="<?=((!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente']))?'/minha-conta':'/cadastro')?>">Minha Conta</a></li>
                                    <li><a href="<?=((!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente']))?'/minha-conta':'/cadastro')?>">Meus Orçamentos</a></li>
                                    <li><a href="/sair">Sair</a></li>
                                </ul>
                                <?php } else { ?>
                                    <a href="/login">Área do Cliente</a>
                                <?php } ?>
                            </li>
                            <li>
                                <a target="_blank" href="https://www.lojadoca.com.br/" id="dropdown2" aria-expanded="false"> <b>VAREJO</b></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="header-middle pt-20">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6 col-lg-2 order-first">
                    <div class="logo text-center text-sm-left mb-30 mb-sm-0">
                        <a href="/home2"><img src="/assets/img/logo/logo.png" alt="logo doca"></a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-5 col-xl-4">
                    <!-- search-form end -->
                    <div class="d-flex align-items-center justify-content-center justify-content-sm-end">
                        <div class="media static-media mr-50 d-none d-lg-flex">
                            <img class="mr-3 align-self-center" src="/assets/img/icon/1.png" alt="icon">
                            <div class="media-body">
                                <div class="phone">
                                    <span class="text-muted">Ligue:</span>
                                </div>
                                <div class="phone">
                                    <a href="tel:++551147530795" class="text-dark">(11) 4753.0795</a>
                                </div>
                            </div>
                        </div>
                        <div class="cart-block-links theme1">
                            <ul class="d-flex">
                                <li>
                                    <a target="_blank" href="https://api.whatsapp.com/send?phone=5511951863986">
                                        <span class="position-relative">
                                            <i class="fab fa-whatsapp"></i>
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=(!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente']) ? '/minha-conta' : '/login')?>">
                                        <span class="position-relative">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </a>
                                </li>
                                <li class="mr-0 cart-block position-relative" id="carregaCarrinhoResult">
                                    <a class="offcanvas-toggle" href="#offcanvas-cart">
                                        <span class="position-relative">
                                     <i class="fa fa-shopping-cart"></i>
                                            <span class="badge cbdg1" id="countItensPedidos"><?php
                                                if(!empty($_SESSION['INFO_CARRINHO_PEDIDOS'])) {
                                                    echo count(unserialize($_SESSION['INFO_CARRINHO_PEDIDOS']));
                                                }
                                            ?></span>
                                        </span>
                                        <span class="cart-total position-relative" id="valorItensPedidos">
                                            <?php
                                            $valor = 0;
                                            if(!empty($_SESSION['INFOUSUARIO']['autentica']['codCliente'])){
                                                if(!empty($_SESSION['INFO_CARRINHO_PEDIDOS'])) {
                                                    $infoCarrinhoSession = unserialize($_SESSION['INFO_CARRINHO_PEDIDOS']);

                                                    foreach ($infoCarrinhoSession as $listaProd) {
                                                        $valor += $listaProd['valor'];
                                                    }
                                                }
                                                echo 'R$ ' . number_format($valor,2,',','.');
                                            } else {
                                                echo 'R$ 0,00';
                                            }
                                            ?>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="mobile-menu-toggle theme1 d-lg-none">
                            <a href="#offcanvas-mobile-menu" class="offcanvas-toggle">
                                <svg viewbox="0 0 800 600">
                                    <path
                                        d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200"
                                        id="top"></path>
                                    <path d="M300,320 L540,320" id="middle"></path>
                                    <path
                                        d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190"
                                        id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318)">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-xl-6 order-lg-first">
                    <div class="search-form pt-30 pt-lg-0">
                        <form class="form-inline position-relative" action="/busca/" method="get">
                            <input class="form-control theme1-border" name="search" id="search" type="search" placeholder="Digite aqui nome do produto ou código...">
                            <button class="btn search-btn theme-bg2 btn-rounded" type="submit"><i class="icon-magnifier"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav id="sticky" class="header-bottom theme1 d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 offset-lg-2 d-flex flex-wrap align-items-center position-relative">
                    <ul class="main-menu d-flex">
                     <li><a href="/">Home</a></li>
                        <li><a href="/a-empresa">A Empresa</a></li>
                       <li>
                            <a href="#">Produtos<i class="ion-ios-arrow-down"></i></a>
                    <ul class="sub-menu">
                        <?php
                        foreach ($listaCategorias as $listaCategoria) {
                            echo '<li><a href="/categoria/' . $listaCategoria['codCategoria'] . '/' . ClassUtils::NormalizaUrl($listaCategoria['descricao']) . '">' . $listaCategoria['descricao'] . '</a></li>';
                        }
                        ?>
                    </ul>
                </li>
              <li><a href="/troca-devolucao-e-arrependimento">Trocas e Devoluções</a></li>
                <li><a href="/garantia">Garantia</a></li>
                       <li> <a href="https://www.lojadoca.com.br/" target="_blank">Varejo</a></li>
                       
                        <li> <a href="/carrinho">Carrinho</a></li>
                        <li><a href="/contato">Fale Conosco</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <div class="mobile-category-nav theme1 d-lg-none py-20">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="hero-side-category">
                        <div class="category-toggle-wrap">
                            <button class="category-toggle"><i class="fa fa-bars"></i> Todas Categorias</button>
                        </div>
                        <nav class="category-menu">
                            <ul>
                               <?php
                                foreach ($listaCategorias as $listaCategoria) {
                                    echo '<li><a href="/categoria/' . $listaCategoria['codCategoria'] . '/' . ClassUtils::NormalizaUrl($listaCategoria['descricao']) . '">' . $listaCategoria['descricao'] . '</a></li>';
                                }
                                ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>