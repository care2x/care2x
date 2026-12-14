<?PHP

//Variablen allgemein
$LDja="    Sim    ";
$LDnein="  Não  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = 'Criar';
$LD_sub_NeuesModulAnlegenTxt= "cria um novo módulo com seus próprios padrões";
$LD_Hinweise="referências";
$LD_HinweiseTxt="referências para o fornecimento de um login dentro do novo módulo";


//Variablen fuer edv_modul_neu.php
$modul_titel="Título do novo módulo:";
$menue_eintrag_ja="Deve ser feita uma entrada no menu padrão (valor padrão).";
$menue_eintrag_nein="Não, obrigado, sem entrada. Um submenu de outro módulo será criado manualmente.";
$modulanlegen="criar módulo";
$LD_menufolge_txt1="Escolha a posição onde deseja inserir a entrada do novo módulo.";
$LD_menufolge_txt2="se nenhuma alteração for feita, o padrão será o fim do menu.";
$LD_automatic="automático";
$LD_stelle="posição";
$LD_weiter="próxima página...";
$LD_mit_untermenu="Marque este campo se planeja criar mais de um submenu; um arquivo com um submenu para fácil expansão será gerado automaticamente.";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="Você inseriu mais de uma palavra ou espaços. Isso não é permitido. Recomenda-se manter a versão reduzida. Clique em \"Não\" para alterar sua entrada.";
$fehleingabe="Nomes de módulo vazios não são permitidos.";
$kontrollmeldung_1="O novo nome do módulo seria:";
$kontrollmeldung_2="chamado";
$kontrollmeldung_3="Criar um módulo com o título mostrado acima?";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="Clique em \"continuar\" para criar o arquivo principal. Mais informações são necessárias.";
$wichtige_info="Clique aqui para conselhos importantes sobre o ajuste dos arquivos \"Modulname\"-main-pass.php e test_person_search.php";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="Escolha. Se nada for alterado, um módulo baseado em paciente será gerado.";
$haken_info="O módulo é baseado em paciente. Ao iniciá-lo, você pode escolher um número de paciente.";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="editar uma tabela existente usando dbForm (digite o nome no campo abaixo)";
$LD_wahl2="Enviar instrução CREATE TABLE (uma consulta padrão é dada em um campo de edição)";
//$LD_wahl3=" Load a DB-designer-file into MySQL (import function)";
$LD_wahl3="Sem mais alterações AGORA, criar um arquivo vazio.";
$setback_fields="Redefinir campos";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="especifique o nome da tabela";
$nenne_tabelle2="<strong>(o mesmo do campo de memorando!)</strong>";
$nenne_suchfeld="especifique o campo de busca (normalmente \"id\")";
$nenne_tab_bezeichner="especifique um nome de texto para o cabeçalho da tabela";
$nenne_anzeigefeld="especifique o campo mostrado na lista de busca (por exemplo, nome/sobrenome)";
$nenne_server="especifique o servidor de banco de dados";
$fertig="criar tabela e concluir o módulo $ModulNeuBez.";

//Variablen fuer radio1_memofeld.php
$infoline="Altere a tabela de exemplo como desejar.</br>";

//Variablen fuer editsql.php
$sql_meldung="A seguinte cadeia SQL foi executada no seu banco de dados.";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="As variáveis root_path ou MoulNeuBez estão vazias. O caminho de destino não pôde ser obtido.";
$err_keinpfad="Interromper. O caminho não existe. Este é um erro do arquivo inc_datei_array.php.";
$err_mainpass_copy="A cópia do arquivo main-pass falhou!";
$err_kopieren="Erro ao copiar ";
$err_fehlgeschlagen=" .<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="Parabéns, o módulo <strong> $ModulNeuBez</strong>está pronto.";


?>
