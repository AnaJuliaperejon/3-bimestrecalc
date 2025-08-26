<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
</head>
<body>
    <h2>Calculadora Simples</h2>
    <form action="controller">
        <input type="hidden" name="num1" id="num1">
        <input type="hidden" name="num2" id="num2">
        <input type="hidden" name="operacao" id="operacao">
        <button onclick="digito(1)"> 1 </button>

        <button onclick="digito(2)"> 2 </button>
      
        <button onclick="digito(3)"> 3 </button> 

        <button onclick="operacao(soma)"> + </button> <br>

        <button onclick="digito(4)"> 4 </button>
       
        <button onclick="digito(5)"> 5 </button>

        <button onclick="digito(6)"> 6 </button>  
        
         <button onclick="operacao(subtracao)"> - </button> <br>
    
        <button onclick="digito(7)"> 7 </button>
       
        <button onclick="digito(8)"> 8 </button>
       
        <button onclick="digito(9)"> 9 </button> 
        
         <button onclick="operacao(multiplicacao)"> x </button> <br>
     
        <button onclick="digito(0)"> 0 </button>
       
        <button onclick="ponto(.)"> . </button>
        
        <button onclick="operacao(divisao)"> / </button> <br>
       
        <input type="submit">


</form>
<script>
    function digito(numero){
        document.getElementByid("num1").value=numero
    }
</script>
</body>
</html>