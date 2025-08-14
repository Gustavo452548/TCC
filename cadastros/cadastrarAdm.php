<!-- HEADER -->
<?php require("../servidor/header.php"); ?>

    <!-- CONTEÚDO -->
    <main>
        <div class="cont-left">
            <div class="imagem">

            </div>
        </div>

        <div class="cont-rigth">
            <div class="containerCadastro">
                <form action="../cadastros/act/cadastrarAdm.act.php" method="post" id="cadastroAdm" enctype="multipart/form-data">
                    <h2>Cadastro ADM</h2>

                    <div class="parte open">
                        <!-- Dados do Usuario -->
                        <div class="dados">
                            <h1>Dados do Administrador</h1>
                            <div>
                                <!-- Nome -->
                                <label for="nomeDesap">Nome:</label>
                                <input type="text" id="nomeAdm" name="nomeAdm" placeholder="Digite o nome completo" required>
                                
                            </div>

                            <div>
                                <!-- Email -->
                                <label for="emailAdm">E-mail:</label>
                                <input type="email" id="emailAdm" name="emailAdm" placeholder="E-mail" required>
                                
                            </div>

                            <div>
                                <!-- Senha -->
                                <label for="senhaAdm">Senha:</label>
                                <input type="password" id="senhaAdm" name="senhaAdm" placeholder="Digite a senha" required>
                                
                            </div>
    
                            <div>
                                 <!-- Data de Nascimento -->
                                <label for="dataNascAdm">Data de Nascimento:</label>
                                <input type="date" id="dataNascAdm" name="dataAdm" required>
        
                            </div>
    
                            <div>
                                <!-- CPF -->
                                <label for="cpfAdm">CPF:</label>
                                <input type="text" class="cpf" id="cpfAdm" name="cpfAdm" placeholder="Digite o CPF" required>
                            </div>
    
                            <div>
                                 <!-- Telefone para Contato -->
                                <label for="telADm">Telefone para Contato:</label>
                                <input type="tel" class="tel" id="telAdm" name="telAdm" placeholder="(00) 00000-0000" required>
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
                    </div>
                    
                    <button type="submit" class="btnParte">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

<!-- FOOTER -->
<?php require("../servidor/footer.php");?>