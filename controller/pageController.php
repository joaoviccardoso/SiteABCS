<?php
@require_once './model/layoutModel.php';

class pageController{
  public function nfe(){
    $layout = new layoutModel('NFe', 'nfe, emissor de nfe, abcs, sistemas, sistemas para empresas', 'NFe : Emissão e Gerenciamento de Nota Fiscal Eletrônica');  
    include "view/page/nfe.php";
    unset($layout);
  }
  public function cte(){
    $layout = new layoutModel('CTe', 'cte, emissor de cte, abcs, sistemas, sistemas para empresas', 'CTe : Emissão e Gerenciamento de Conhecimento de Transporte');  
    include "view/page/cte.php";
    unset($layout);
  }
  public function premium(){
    $layout = new layoutModel('premium', 'gerenciador comercial, abcs, sistemas, sistemas para empresas', 'Premium : Gerenciador para Empresas');  
    include "view/page/premium.php";
    unset($layout);
  }
  public function citrus(){
    $layout = new layoutModel('citrus', 'gerenciador para fazendas, citricultura, abcs, sistemas, sistemas para empresas', 'Citrus : Gestão de Fazendas de Citricultura');  
    include "view/page/citrus.php";
    unset($layout);
  }
  public function mosaico(){
    $layout = new layoutModel('mosaico', 'gerenciador para moteis, motelaria, abcs, sistemas, sistemas para empresas', 'Mosaico : Segurança e Gestão para Motéis');  
    include "view/page/mosaico.php";
    unset($layout);
  }
  public function nfce(){
    $layout = new layoutModel('nfce', 'NFCe, emissor de NFCe, motelaria, abcs, sistemas, sistemas para empresas', 'NFCe : Emissão e Gerenciamento de Cupom NFCe');  
    include "view/page/nfce.php"; 
    unset($layout);
  }
  public function sysin(){
    $layout = new layoutModel('sysin', 'gerenciador para hoteis, hotelaria, abcs, sistemas, sistemas para empresas', 'SysIn : Segurança e Gestão para Hotéis');  
    include "view/page/sysin.php";
    unset($layout);
  }
  public function mdfe(){
    $layout = new layoutModel('mdfe', 'mdfe, transporte, manifesto, abcs, sistemas, sistemas para empresas', 'MDFe : Emissão e Gerenciamento de Manifesto de Transporte');  
    include "view/page/mdfe.php";
    unset($layout);
  }
  public function sobre()
  {
    $layout = new layoutModel('sobre', 'sobre, empresa, abcs informática, tecnologia, suporte, infraestrutura de ti', 'Sobre a ABCS Informática : Nossa história, missão, visão e valores');
    include "view/page/sobre.php";
    unset($layout);
  }
  public function manutencao()
  {
    $layout = new layoutModel('manutencao', 'manutenção de computadores, manutenção de impressoras, upgrade de componentes, suporte técnico, abcs, infraestrutura de ti', 'Manutenção de Equipamentos para sua Empresa : Computadores, Impressoras e Upgrades');
    include "view/page/manutencao.php";
    unset($layout);
  }
  public function restaurante1()
  {
    $layout = new layoutModel('restaurante1', 'restaurante, sistema para restaurantes, abcs, sistemas', 'Restaurante : Gestão para Seu Restaurante');
    include "view/page/restaurante1.php";
    unset($layout);
  }
  public function sistemas()
  {
    $layout = new layoutModel('sistemas', 'sistemas para empresas, gerenciador comercial, emissor de nfe, abcs, sistemas', 'Sistemas : Soluções digitais para a gestão do seu negócio');
    include "view/page/sistemas.php";
    unset($layout);
  }
  public function pay()
  {
    $layout = new layoutModel('pay', 'pagamento, sistema de pagamento, abcs, sistemas', 'Pay : Soluções de Pagamento para sua Empresa');
    include "view/page/pay.php";
    unset($layout);
  }
  public function privacidade()
  {
    $layout = new layoutModel('privacidade', 'privacidade, política de privacidade, abcs, sistemas', 'Privacidade : Nossa Política de Privacidade');
    include "view/page/privacidade.php";
    unset($layout);
  }
  public function certificado()
  {
    $layout = new layoutModel('certificado', 'certificado, digital, segurança, abcs, sistemas', 'Certificado Digital : Nossa Solução de Certificação');
    include "view/page/certificado.php";
    unset($layout);
  }
  public function produtosEhAluguel()
  {
    $layout = new layoutModel('produtosEhAluguel', 'produtos, aluguel, abcs, sistemas', 'Produtos e Aluguel : Nossa Solução para a Gestão de Produtos e Aluguéis');
    include "view/page/produtosEhAluguel.php";
    unset($layout);
  }
  public function sites()
  {
    $layout = new layoutModel('sites', 'sites, web, abcs, sistemas', 'Sites : Nossa Solução para a Criação de Sites');
    include "view/page/sites.php";
    unset($layout);
  }
}