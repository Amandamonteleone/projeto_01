<form method='POST' action='/usuario/salvar'> <!--pegar informações de local especifico no caso no usuário salvar do back-end -->

	@csrf<br> <!-- token para segurança maior -->

	Nome:<br>
	<input type='text' name='nome'id='nome' placeholder='Digite seu nome...'><br><br> <!--input nome -->

	Email:<br>
	<input type='text' name='email' id='email' placeholder='maria@email.com'><br><br><!--input email -->

	CEP:<br>
	<input type='text' id='cep' name='cep' maxlength='8' placeholder='99999999'> <!--input cep -->
	<p id="secret">­</p>
	Rua:<br>
	<input type='text' id='rua' name='rua' placeholder='Digite a rua...' readonly><br><br> <!--input rua -->

	Bairro:<br>
	<input type='text' id='bairro' name='bairro' placeholder='Digite o bairro...' readonly><br><br> <!--input bairro -->

	Cidade:<br>
	<input type='text' id='cidade' name='cidade' placeholder='Digite a cidade...' readonly><br><br> <!--input cidade -->

	Estado:<br>
	<input type='text' id='estado' name='estado' placeholder='Digite o estado...' readonly><br> <!--input estado -->

	<!-- todos esses inputs são campos obrigatórios para preencher -->
	<button id='enviar'>Salvar</button> <!--botão salvar-->
</form> <!-- fecha o form no caso, a busca dos inputs -->

<script>
	document.getElementById('cep').addEventListener('blur', function() { //quando blur então...
		let cep = this.value.replace(/\D/g, ''); //remove qualquer ponto ou barra que estiver no input que o usuário colocou
		if (cep.length == 8 ) { //se cep for maior que 8 dígitos então...
			fetch(`https://viacep.com.br/ws/${cep}/json/`) //pescar dados de...
				.then(r => r.json()) //o código daqui para baixo verifica se o CEP realmente existe
				.then(d => {
					if (d.erro) {
						alert('CEP inválido');
						return;
					} //*explicação fechada*
					document.getElementById('rua').value = d.logradouro; //pega o id rua e compara com o valor
					document.getElementById('bairro').value = d.bairro; // pega o valor bairro e compara com o valor
					document.getElementById('cidade').value = d.localidade; // pega o valor cidade e compara com o valor
					document.getElementById('estado').value = d.uf; // pega o valor estado e compara com o valor

				});
		}
	});
	
	//Variáveis do cadastro
	let paragrafo = document.getElementById('secret')
	let botao = document.getElementById('enviar');
	let nome = document.getElementById('nome');
	let email = document.getElementById('email');
	const campoV = document.getElementById("cep");
	const campo1 = document.getElementById("rua");
	const campo2 = document.getElementById("bairro");
	const campo3 = document.getElementById("cidade");
	const campo4 = document.getElementById("estado");

	//Sempre que o botão enviar for clicado o JS envia uma mensagem "Cadastro feito com sucesso!" ou "Preencha todos os campos!"
	botao.addEventListener('click', function(){
		// Cria uma variável que valida se os campos estão vazios
		const validacao = 
		nome.value == "" ||
		email.value == "" ||
		campo2.value == "" ||
		campo1.value == "" ||
		campo3.value == "" ||
		campoV.value == "" ||	
		campo4.value == "" ;	
		
		if (!validacao){
			//Se todos os campos estiverem preenchidos corretamente o JS envia essa mensagem:
			alert('Cadastro feito com sucesso!');
		}else{
			//Se algum campo estiver vaizo o JS envia essa mensagem:
			alert('Preencha todos os campos!');
		}
	});

	campoV.addEventListener('input', function(){
		if (this.value.length > 0){
			secret.textContent = "psiu. clique 'TAB' para continuar...";
		}
	});

</script>
<style>
	input:read-only{
		background-color: #cfcdcd;
	}
	#secret{
		font-size: 10px;
		color: #7f49b4;
		font-weight: bold;
	}
	form {
		background-color: #141414;
		padding: 80px;
		padding-top: 8px;
		margin-bottom: 32px;
		border-radius: 8px;
		transition: 0.3s ease-in-out;
	}

	form:hover {
		box-shadow: 0 10px 30px rgba(127, 73, 180, 0.8);
		transform: scale(1.01);
	}

	button {
		cursor: pointer;
		border-radius: 4px;
		margin-top: 10px;
		padding: 8px;
		border: none;
		margin-left: 60px;
		transition: 0.3s ease-in-out;
		background-color: #cfcfcf;
		color: #141414;
	}
	button:hover{
		color: #cfcfcf;
		background-color: #7f49b4;
		transform: scale(1.02);
	}
	button:active{
		transform: scale(0.98);
	}
	input {
		border-radius: 4px;
		padding: 8px;
		border: none;
	}

	body {
		background-color: #cfcfcf;
		color: #cfcfcf;
		font-size: 16px;
		padding-top: 50px;
		display: flex;
		justify-content: center;
		font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	}
</style>