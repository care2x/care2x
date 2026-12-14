<?PHP

//Variablen allgemein
$LDja="    是    ";
$LDnein="  否  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = '创建';
$LD_sub_NeuesModulAnlegenTxt= "使用您自己的默认值创建新模块";
$LD_Hinweise="参考说明";
$LD_HinweiseTxt="在新模块中提供登录的参考说明";


//Variablen fuer edv_modul_neu.php
$modul_titel="新模块标题：";
$menue_eintrag_ja="是否应在标准菜单中创建条目（标准值）。";
$menue_eintrag_nein="不，谢谢，不要条目。将手动创建另一个模块的子菜单。";
$modulanlegen="创建模块";
$LD_menufolge_txt1="请选择您想插入新模块条目的位置。";
$LD_menufolge_txt2="如果未做更改，标准位置为菜单末尾。";
$LD_automatic="自动";
$LD_stelle="位置";
$LD_weiter="下一页...";
$LD_mit_untermenu="如果您计划创建多个子菜单，请勾选此字段，系统将自动生成带子菜单的文件以便扩展。";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="您输入了多个单词或空格字符。这是不允许的。建议保留简化版本。点击“否”更改您的输入。";
$fehleingabe="不允许空模块名称。";
$kontrollmeldung_1="模块的新名称将是：";
$kontrollmeldung_2="称为";
$kontrollmeldung_3="使用上面显示的标题创建模块吗？";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="请点击“继续”创建主文件。还需要更多信息。";
$wichtige_info="点击此处查看调整文件“Modulname”-main-pass.php 和 test_person_search.php 的重要建议";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="请选择。如果不做更改，将生成以患者为基础的模块。";
$haken_info="该模块以患者为基础。启动时，您可以选择患者编号。";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="使用 dbForm 编辑现有表（在下方字段中键入名称）";
$LD_wahl2="发送 CREATE TABLE STATEMENT（编辑字段中给出了默认查询）";
//$LD_wahl3=" Load a DB-designer-file into MySQL (import function)";
$LD_wahl3="现在不要再更改，创建空文件。";
$setback_fields="重置字段";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="指定表名";
$nenne_tabelle2="<strong>（与备忘字段中的相同！）</strong>";
$nenne_suchfeld="指定搜索字段（通常为 \"id\"）";
$nenne_tab_bezeichner="指定表标题的字符串名称";
$nenne_anzeigefeld="指定搜索列表中显示的字段（例如姓名/名）";
$nenne_server="指定数据库服务器";
$fertig="创建表并完成模块 $ModulNeuBez。";

//Variablen fuer radio1_memofeld.php
$infoline="按您的意愿更改示例表。</br>";

//Variablen fuer editsql.php
$sql_meldung="以下 SQL 字符串已在您的数据库中执行。";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="变量 root_path 或 MoulNeuBez 为空。无法获取目标路径。";
$err_keinpfad="停止。路径不存在。这是文件 inc_datei_array.php 的错误。";
$err_mainpass_copy="复制 main-pass 文件失败！";
$err_kopieren="复制时发生错误 ";
$err_fehlgeschlagen=" 。<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="恭喜，模块 <strong> $ModulNeuBez</strong>已完成。";


?>
