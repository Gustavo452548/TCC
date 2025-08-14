<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<?php require("../servidor/admLogado.php"); ?>

    <!-- CONTEÚDO -->
    <main>
        <div class="cont-left">
            <div class="imagem">

            </div>
        </div>

        <div class="cont-rigth">
            <div class="containerCadastro">
                <form action="../cadastros/act/cadastrarDesaparecido.act.php" method="post" id="cadastroDesaparecido" enctype="multipart/form-data">
                    <h2>Cadastro de Desaparecido</h2>

                    <div class="parte open">
                        <!-- Dados do Usuario -->
                        <div class="dados">
                            <h1>Dados do desaparecido</h1>
                            <div>
                                <!-- Nome -->
                                <label for="nomeDesap">Nome:</label>
                                <input type="text" id="nomeDesap" name="nomeDesap" placeholder="Digite o nome completo" required>
                                
                            </div>
    
                            <div>
                                 <!-- Data de Nascimento -->
                                <label for="dataNascDesap">Data de Nascimento:</label>
                                <input type="date" id="dataNascDesap" name="dataNascDesap" required>
        
                            </div>
    
                            <div>
                                <!-- Data do Desaparecimento -->
                                <label for="dataDesaparecimento">Data do Desaparecimento:</label>
                                <input type="date" id="dataDesaparecimento" name="dataDesaparecimento" required>
    
                            </div>

                            <div>
                                <!-- ultimo Local Visto -->
                                <label for="ultimoLocal">Último Local Visto:</label>
                                <input type="text" id="ultimoLocal" name="ultimoLocal" placeholder="Rua, num, bairro, estado...">
    
                            </div>
    
                            <div>
                                    <!-- RG -->
                                <label for="rgDesaparecido">RG:</label>
                                <input type="text" class="rg" id="rgDesaparecido" name="rgDesaparecido" placeholder="Digite o RG" required>
    
                            </div>
    
                            <div>
                                <!-- CPF -->
                                <label for="cpfDesaparecido">CPF:</label>
                                <input type="text" class="cpf" id="cpfDesaparecido" name="cpfDesaparecido" placeholder="Digite o CPF" required>
            
                            </div>
    
                            <div>
                                 <!-- Telefone para Contato -->
                                <label for="telContato">Telefone para Contato:</label>
                                <input type="tel" class="tel" id="telContato" name="telContato" placeholder="(00) 00000-0000" required>
    
                            </div>
    
                            <h1>Endereço</h1>
    
                            <div>
                                    <!-- CEP -->
                                <label for="cep">CEP <p class="import">*</p>:</label>
                                <input type="text" class="cep" id="cep" name="cep" placeholder="Digite o cep" required>
    
                            </div>
    
                            <div>
                                    <!-- Rua -->
                                <label for="rua">Rua:</label>
                                <input type="text" id="rua" name="rua" placeholder="Digite a rua" required>
                                
    
                            </div>
    
                            <div>
                                    <!-- bairro -->
                                <label for="bairro">Bairro:</label>
                                <input type="text" id="bairro" name="bairro" placeholder="Digite o bairro" required>
    
                            </div>
    
                            <div>
                                    <!-- cidade -->
                                <label for="cidade">Cidade:</label>
                                <input type="text" id="cidade" name="cidade" placeholder="Digite a cidade" required>
    
                            </div>
    
                            <div class="endereco">
                                    <!-- Estado -->
                                <label for="estado">Estado:</label>
                                <select id="estado" name="estado" required>
                                    <option value="">Selecione um estado</option>
                                    <option value="AC">Acre</option>
                                    <option value="AL">Alagoas</option>
                                    <option value="AP">Amapá</option>
                                    <option value="AM">Amazonas</option>
                                    <option value="BA">Bahia</option>
                                    <option value="CE">Ceará</option>
                                    <option value="DF">Distrito Federal</option>
                                    <option value="ES">Espírito Santo</option>
                                    <option value="GO">Goiás</option>
                                    <option value="MA">Maranhão</option>
                                    <option value="MT">Mato Grosso</option>
                                    <option value="MS">Mato Grosso do Sul</option>
                                    <option value="MG">Minas Gerais</option>
                                    <option value="PA">Pará</option>
                                    <option value="PB">Paraíba</option>
                                    <option value="PR">Paraná</option>
                                    <option value="PE">Pernambuco</option>
                                    <option value="PI">Piauí</option>
                                    <option value="RJ">Rio de Janeiro</option>
                                    <option value="RN">Rio Grande do Norte</option>
                                    <option value="RS">Rio Grande do Sul</option>
                                    <option value="RO">Rondônia</option>
                                    <option value="RR">Roraima</option>
                                    <option value="SC">Santa Catarina</option>
                                    <option value="SP">São Paulo</option>
                                    <option value="SE">Sergipe</option>
                                    <option value="TO">Tocantins</option>
                                </select>
                            </div>
    
                            <div class="endereco">
                                    <!-- Rua -->
                                <label for="num">Número:</label>
                                <input type="text" id="num" name="num" placeholder="Digite o número" required>
    
                            </div>
    
                            <div class="endereco">
                                    <!-- Rua -->
                                <label for="numApt">Número Apt:</label>
                                <input type="text" id="numApt" name="numApt" placeholder="Digite o numéro do apmt">
    
                            </div>
    
                        </div>

                        <div class="btns">
                            <button type="button" class="btnParte" onclick="proxParte()">Próximo</button>
                        </div>

                    </div>

                    <div class="parte">
                        <!-- caracteristicas Usuario -->
                        <div class="caracteristicas">
                            <h1>Características do Desaparecido</h1>
                            <!-- Altura -->
                            <label for="altura" id="altura">Altura:</label>
                            <input type="number" id="altura" name="altura" step="0.01" placeholder="Digite a altura em metros" required>

                            <div class="radios">
                                <!-- Gênero -->
                                <label>Gênero:</label>
                                <div>
                                    <label for="generoMasculino">Masculino</label>
                                    <input type="radio" id="generoMasculino" name="genero" value="Masculino" required>

                                    <label for="generoFeminino">Feminino</label>
                                    <input type="radio" id="generoFeminino" name="genero" value="Feminino" required>

                                    <label for="generoOutro">Outro</label>
                                    <input type="radio" id="generoOutro" name="genero" value="Outro" required>
                                </div>
                            </div>

                            <div class="radios">
                                <!-- Cor da Pele -->
                                <label>Cor da Pele:</label>
                                <div>
                                    <label for="corPeleBranca">Branca</label>
                                    <input type="radio" id="corPeleBranca" name="corPele" value="Branca" required>
                            
                                    <label for="corPeleNegra">Negra</label>
                                    <input type="radio" id="corPeleNegra" name="corPele" value="Negra" required>
                                
                                    <label for="corPeleParda">Parda</label>
                                    <input type="radio" id="corPeleParda" name="corPele" value="Parda" required>
                                
                                    <label for="corPeleAmarela">Amarela</label>
                                    <input type="radio" id="corPeleAmarela" name="corPele" value="Amarela" required>
                                
                                    <label for="corPeleIndigena">Indígena</label>
                                    <input type="radio" id="corPeleIndigena" name="corPele" value="Indígena" required>
                                </div>
                            </div>
                            
                            
                            <div class="radios">
                                <!-- Cor dos Olhos -->
                                <label>Cor dos Olhos:</label>
                                <div>
                                    <label for="corOlhosCastanhos">Castanhos</label>
                                    <input type="radio" id="corOlhosCastanhos" name="corOlhos" value="Castanhos" required>
                               
                                    <label for="corOlhosAzuis">Azuis</label>
                                    <input type="radio" id="corOlhosAzuis" name="corOlhos" value="Azuis" required>
                                
                                    <label for="corOlhosVerdes">Verdes</label>
                                    <input type="radio" id="corOlhosVerdes" name="corOlhos" value="Verdes" required>
                                
                                    <label for="corOlhosPretos">Pretos</label>
                                    <input type="radio" id="corOlhosPretos" name="corOlhos" value="Pretos" required>
                                </div>    
                            </div>

                            <div class="radios">                          
                                <!-- Tipo de Cabelo -->
                                <label>Tipo de Cabelo:</label>
                                <div>
                                    <label for="tipoCabeloLiso">Liso</label>
                                    <input type="radio" id="tipoCabeloLiso" name="tipoCabelo" value="Liso" required>
                                
                                    <label for="tipoCabeloOndulado">Ondulado</label>
                                    <input type="radio" id="tipoCabeloOndulado" name="tipoCabelo" value="Ondulado" required>
                                
                                    <label for="tipoCabeloCrespo">Crespo</label>
                                    <input type="radio" id="tipoCabeloCrespo" name="tipoCabelo" value="Crespo" required>
    
                                    <label for="tipoCabeloCareca">Careca</label>
                                    <input type="radio" id="tipoCabeloCareca" name="tipoCabelo" value="Careca" required>
                                </div>

                            </div>
                            
                             <div class="radios">
                                 <!-- Cor do Cabelo -->
                                 <label>Cor do Cabelo:</label>
                                 <div>
                                     <label for="corCabeloPreto">Preto</label>
                                     <input type="radio" id="corCabeloPreto" name="corCabelo" value="Preto" required>
                                 
                                     <label for="corCabeloCastanho">Castanho</label>
                                     <input type="radio" id="corCabeloCastanho" name="corCabelo" value="Castanho" required>
                                 
                                     <label for="corCabeloLoiro">Loiro</label>
                                     <input type="radio" id="corCabeloLoiro" name="corCabelo" value="Loiro" required>
                                 
                                     <label for="corCabeloRuivo">Ruivo</label>
                                     <input type="radio" id="corCabeloRuivo" name="corCabelo" value="Ruivo" required>
     
                                     <label for="corCabeloRuivo">Grisalho</label>
                                     <input type="radio" id="corCabeloRuivo" name="corCabelo" value="grisalio" required>
     
                                     <label for="corCabeloRuivo">Outro</label>
                                     <input type="radio" id="corCabeloRuivo" name="corCabelo" value="grisalio" required>
                                 </div>
                             </div>

                             
                            </div>
                          <!-- Características Físicas -->
                          <div class="radios" id="caracUnicas">
                              
                              <label for="caracteristicasUnicas">Características Físicas:</label>
                              <textarea id="caracteristicasUnicas" name="caracteristicasUnicas" rows="4" placeholder="Descreva as características físicas únicas do desaparecido"></textarea>
      
                          </div>
                        
                        <div class="btns">
                            <button type="button" class="btnParte" onclick="voltarParte()">Voltar</button>
                            <button type="button" class="btnParte" onclick="proxParte()">Próximo</button>
                        </div>

                    </div>

                    <div class="parte">
                        <!-- Foto do Desaparecido -->
                        <div id="imgContent">
                            <div class="img">
                                <img id="previewImagem" src="/trail/imagens/pessoas/placeholder.jpg" alt="Pré-visualização da Imagem">
                            </div>
                            <div>
                                <label class="custom-file-label" for="foto">Escolher Imagem</label>
                                <input type="file" id="foto"  class="inputImagem" name="fotoDesaparecido" accept="image/*">
                            </div>
                        </div>


                         <!-- Botão -->
                        <div class="btns">
                            <button type="button" class="btnParte" onclick="voltarParte()">Voltar</button>
                            <button type="submit" class="btnParte">Cadastrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>


<!-- FOOTER -->

<?php require("../servidor/footer.php");?>