<?php
 /*o include se der erro ele nao interrope o script, 
   o require se der erro interrope o script

   include_once verifica se o arquivo ja foi inserido e se ja foi , nao vai voltar a inserir o mesmo acontece com o requeri_once. 


 */

require 'header.php';
?>
<?php echo "Olá pessoal"; ?>

<?php
include 'footer.php';
?>

