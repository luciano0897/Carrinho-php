<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho com PHP</title>
   <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <h2 class="title">Carrinho com PHP</h2>
    <div class="carrinho-container">
    <?php
$items = array(['nome' => 'Curso1','imagem' =>'imagem/arthur.jpg','preco' => 200.00],
['nome' => 'Curso2','imagem'=> 'imagem/inimigo.png','preco' => 100.00],
['nome' => 'Curso3','imagem'=> 'imagem/inimigoPL.gif','preco' => 100.00],
['nome' => 'Curso4','imagem'=> 'imagem/velhaMulher.png','preco' => 400.00]);

foreach ($items as $key => $value){
    ?>

    <div class="produto">
        <img src="<?php echo $value['imagem'] ?>"/>
        <a href="?adicionar=<?php echo $key ?>">Adicionar ao carrinho</a>
       <a href="?limpar=1"> Limpar carrinho</a>
     
    </div>
  
    <?php
}
?> 
</div>
  <?php 
  if(isset($_GET['limpar'])){
    unset($_SESSION['carrinho']); //limpa a sessão do carrinho
    header('Location: ' .strtok($_SERVER["REQUEST_URI"], '?')); //recarrega apágina sem parametros
  exit;
  }
  if(isset($_GET['adicionar'])){
        //vamos adicionar ao carrinho
        $idProduto = (int) $_GET['adicionar'];
        if(isset($items[$idProduto])){
            if(isset($_SESSION['carrinho'][$idProduto])){
                $_SESSION['carrinho'][$idProduto]['quantidade']++;
            }else{
                $_SESSION['carrinho'][$idProduto] = array(
                    'quantidade' =>1,
                    'nome' =>$items[$idProduto]['nome'],
                    'preco'=>$items[$idProduto]['preco']
                    );
            }
            header('Location: ' .strtok($_SERVER["REQUEST_URI"], '?'));
            exit;

        }else{
            die('Você não pode adicionar um item que nao existe.');
        }
    }
?>

<h2 class="title">carrinho</h2>
<div class="carrinho-container">
    <?php foreach ($items as $key => $value): ?>
    <div class="produto">
        <img src="<?php echo htmlspecialchars($value['imagem']); ?>" alt="<?php echo htmlspecialchars($value['nome']);?>" width="120"/>
        <div><?php echo htmlspecialchars($value['nome']); ?> - R$ <?php echo number_format($value['preco'],2,',','.'); ?></div>
        <a href="?adicionar=<?php echo $key; ?>">Adicionar ao carrinho</a>
    </div>
<?php endforeach; ?>
</div>

<?php
if(empty($_SESSION['carrinho'])){
    echo '<p>O carrinho está vazio.</p>';
}else{
$total = 0;
foreach ($_SESSION['carrinho'] as $key => $value){
   //nome do produto
   //quantidade
   //preco
   $subtotal =$value['quantidade']*$value['preco'];
   $total = $total + $subtotal; 
  
   echo '<p>Nome: '. htmlspecialchars($value['nome']).
   ' | Quantidade: '.(int)$value['quantidade'].
   ' | Preço: '.number_format($subtotal, 2, ',', '.').'</p>';
   
}
    echo '<h3>Valor total do carrinho: R$ '.number_format($total, 2, ',', '.').'</h3>'; 
}
?>
</body>
</html>
