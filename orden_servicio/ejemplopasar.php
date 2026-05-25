<head>
<script language="javascript">
function enviaformulario() {
win = window.open('','myWin','toolbars=0'); 
document.myForm.target='myWin';
document.myForm.submit();
}
</script>
</head>
<body>
<form action="http://tutores.org" method="get" name="myForm">
<input type="text" name="usuario" />
<input type="submit" value="Enviar" id="windoname" onClick="enviaformulario();"/>
</form>
</body>