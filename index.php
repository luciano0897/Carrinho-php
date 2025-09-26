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
$items = array(['nome' => 'Curso1','imagem' =>'imagem/arthur.jpg','preco' =>'200'],
['nome' => 'Curso2','imagem'=> 'imagem/inimigo.png','preco' =>'100'],
['nome' => 'Curso3','imagem'=> 'imagem/inimigoPL.gif','preco' =>'100'],
['nome' => 'Curso4','imagem'=> 'imagem/velhaMulher.png','preco' =>'400']);

foreach ($items as $key => $value){
    ?>

    <div class="produto">
        <img src="<?php echo $value['imagem'] ?>"/>
        <a href="?adicionar=<?php echo $key ?>">Adicionar ao carrinho</a>
       
    </div>
  
    <?php
}
?> 
</div>
  <?php 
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
            echo '<script>alert("O item foi adicionador ao carrinho!"); </script>';

        }else{
            die('Você não pode adicionar um item que nao existe.');
        }
    }
?>

<h2 class="title">carrinho</h2>

<?php

$total = 0;
foreach ($_SESSION['carrinho'] as $key => $value){
   //nome do produto
   //quantidade
   //preco
   $subtotal =$value['quantidade']*$value['preco'];
   $total = $total + $subtotal; 
  
   echo '<p>Nome: '.$value['nome'].
   ' | Quantidade: '.$value['quantidade'].
   ' | Preço: '.$subtotal.'</p>';
   
}
    echo '<h3>Valor total do carrinho: R$ '.$total.'</h3>'; 
?>
</body>
</html>
