<?php

require ('./roots.php');
require ($root_path . 'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables=array('date_time.php');

define('LANG_FILE', 'nursing.php');
$local_user='ck_pflege_user';
require_once ($root_path . 'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save'));
require_once ($root_path . 'include/core/inc_config_color.php'); // load color preferences

$thisfile  =basename(__FILE__);
/* Create charts object */
require_once ($root_path . 'include/care_api_classes/class_charts.php');
$charts_obj=new Charts;

switch ($winid)
    {
    case "diag_ther_dailyreport":
        $title        =$LDDailyDiagTher;

        $element      ="diag_ther_dailyreport";
        $notes_type_nr=7;
        break;

    case "kg_atg_etc":
        $title        =$LDPtAtgEtcTxt;

        $element      ="kg_atg_etc";
        $notes_type_nr=8;
        break;

    case "diet":
        $title        =$LDDiet;

        $element      ="diet";
        $sformat      =1;
        $notes_type_nr=23;
        break;

    case "anticoag_dailydose":
        $title        =$LDAntiCoagTxt;

        $element      ="anticoag_dailydose";
        $sformat      =1;
        $notes_type_nr=10;
        break;

    case "iv_needle":
        $title        =$LDIvPort;

        $element      ="iv_needle";
        $sformat      =1;
        $notes_type_nr=9;
        break;
    }

//$dbtable='care_nursing_station_patients_curve';

/* Load date formatter */
require_once ($root_path . 'include/core/inc_date_format_functions.php');

if ($mode == 'save' && $sformat && (trim($short_notes) == ''))
    $mode='';

if ($mode == 'save' && !$sformat && (trim($notes) == ''))
    $mode='';

if ($mode == 'save')
    {
    $_POST['encounter_nr']  =$pn;
    $_POST['date']          =date('Y-m-d', mktime(0, 0, 0, $mo, $dy, $yr));
    $_POST['personell_name']=($_SESSION['sess_user_name'] ?? '');

    if ($charts_obj->saveChartNotesFromArray($_POST, $notes_type_nr))
        {
        header ("location:$thisfile?sid=$sid&lang=$lang&edit=$edit&saved=1&pn=$pn&station=$station&winid=$winid&yr=$yr&mo=$mo&dy=$dy&dystart=$dystart&dyname=$dyname&sformat=$sformat");
        }
    }
else
    { // end of if(mode==save)
    $count     =0;
    $chartnotes=$charts_obj->getDayChartNotes($pn, $notes_type_nr, date('Y-m-d', mktime(0, 0, 0, $mo, $dy, $yr)));

    if (is_object($chartnotes))
        {
        $count=$chartnotes->RecordCount();
        include_once ($root_path . 'modules/news/includes/inc_editor_fx.php');
        include_once ($root_path . 'include/core/inc_date_format_functions.php');
        }
    }

# Set the input name
if ($sformat)
    {
    $input_name='short_notes';
    }
else
    {
    $input_name='notes';
    }
?>

<?php
html_rtl ($lang);
?>

<HEAD>
    <?php echo setCharSet(); ?>

    <TITLE><?php echo care2x_h($title)." $LDInputWin" ?></TITLE>

<?php
require ($root_path . 'include/core/inc_js_gethelp.php');
require ($root_path . 'include/core/inc_css_a_hilitebu.php');
?>

<script language = "javascript">
    <!--


    function resetinput()
        {
        document.infoform.reset();
        }

    function pruf(d)
        {
        if (d.<?php echo care2x_h($input_name); ?>.value == "")
            return false;

        else
            return true
        }

    function parentrefresh()
        {
        window.opener.location.href = "nursing-station-patientdaten-kurve.php?sid=<?php echo "
        ".care2x_h($sid)." & lang = ".care2x_h($lang)." & edit = ".care2x_h($edit)." & station = ".care2x_h($station)." & pn = ".care2x_h($pn)." & tag = ".care2x_h($dystart)." & kmonat = ".care2x_h($monstart)." & jahr
            = ".care2x_h($yrstart)." & tagname = ".care2x_h($dyname)."
        " ?>&nofocus=1";
        }

    function sethilite(d)
        {
        d.focus();
        d.value = d.value + "*";
        d.focus();
        }

    function endhilite(d)
        {
        d.focus();
        d.value = d.value + "**";
        d.focus();
        }
    //-->
</script>

<STYLE type = text/css>
    div.box
        {
        border:       double;
        border-width: thin;
        width:        100%;
        border-color: black;
        }
</style>
</HEAD>

<BODY bgcolor = "#99ccff"
      TEXT = "#000000"
      LINK = "#0000FF"
      VLINK = "#800080"
      topmargin = "0"
      marginheight = "0"
      onLoad = "<?php if($saved) echo "parentrefresh();"; ?>if (window.focus) window.focus(); document.infoform.<?php echo care2x_h($input_name); ?>.focus();">
    <table border = 0 width = "100%">
        <tr>
            <td><b><font face = verdana,arial size = 5 color = maroon>

                <?php
                echo care2x_h($title) . '<br><font size=4>';
                echo $LDFullDayName[$dyidx] . ' (' . care2x_h(formatDate2Local(date('Y-m-d', mktime(0, 0, 0, $mo, $dy, $yr)),
                                                                      $date_format)) . ')</font>';
                ?>

                </font></b>
            </td>

            <td align = "right"
                valign = "top"><a href = "javascript: gethelp('nursing_feverchart_xp.php', <?php echo care2x_h(json_encode($winid,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,
                                                              '',                          '',
                                                              '<?php echo care2x_h($title) ?>')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?>

                </a><a href = "javascript: window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?>

                </a>

                </nobr>
            </td>
        </tr>
    </table>

    <font face = verdana,arial size = 3>

    <form name = "infoform" action = "<?php echo $thisfile ?>" method = "post" onSubmit = "return pruf(this)">
        <font face = verdana,arial size = 2>

        <?php
        if ($count)
            {
            $tbg       ='background="' . $root_path . 'gui/img/common/' . $theme_com_icon . '/tableHeaderbg3.gif"';
        ?>

            <table border = 0 cellpadding = 4 cellspacing = 1 width = 100%>
                <tr bgcolor = "#f6f6f6">
                    <td <?php echo $tbg; ?>><FONT SIZE = -1 FACE = "Arial" color = "#000066"><?php echo $LDTime; ?></td>

                    <td <?php echo
    $tbg; ?>><FONT SIZE = -1 FACE = "Arial" color = "#000066"><?php echo $LDCurrentEntry; ?></td>

                    <td <?php echo
    $tbg; ?>><FONT SIZE = -1 FACE = "Arial" color = "#000066"><?php echo $LDCreatedBy; ?></td>
                </tr>

            <?php
                $toggle=0;

                while ($row=$chartnotes->FetchRow())
                    {
                    if ($toggle)
                        $bgc='#efefef';
                    else
                        $bgc='#f0f0f0';

                    $toggle=!$toggle;
                    //if(!empty($row['short_notes'])) $bgc='yellow';

            ?>

                    <tr bgcolor = "<?php echo care2x_h($bgc); ?>" valign = "top">
                        <td><FONT SIZE = 1 FACE = "Arial">
                    <?php
                            if ($row['time'])
                                echo care2x_h($row['time']);
                    ?></td>

                        <td><FONT SIZE = -1 FACE = "Arial" color = "#000033">

                    <?php
                            if (!$sformat && !empty($row['notes']))
                                echo nl2br(care2x_h($row['notes']));

                            elseif ($sformat && !empty($row['short_notes']))
                                echo '[ ' . care2x_h($row['short_notes']) . ' ]';
                    ?>
                        </td>

                        <td><FONT SIZE = 1 FACE = "Arial">
                    <?php
                            if ($row['personell_name'])
                                echo care2x_h($row['personell_name']);
                    ?></td>
                    </tr>

            <?php
                    }
            ?>
            </table>

        <?php
            }

        if ($sformat)
            {
            echo $LDSFormatPrompt
        ?>

            <p>
            <input type = "text" name = "short_notes" value = "<?php echo care2x_h($short_notes) ?>" size = 16 maxlength = 16>

        <?php
            }
        else
            {
        ?>

            <p>
            <font face = verdana,arial size = 2><b><?php echo $LDEntryPrompt ?>:</b>

            <br></font>

            <textarea cols = "16" rows = "10" name = "notes" wrap = "physical"><?php echo care2x_h($notes) ?></textarea>

            <br>
            &nbsp;<a href = "javascript: sethilite(document.infoform.notes)"><img <?php echo
    createComIcon($root_path, 'hilite-s.gif', '0') ?>></a>
            <a href = "javascript: endhilite(document.infoform.notes)"><img <?php echo
    createComIcon($root_path, 'hilite-e.gif', '0') ?>></a>

        <?php
            }
        ?>

        <input type = "hidden" name = "sid" value = "<?php echo care2x_h($sid) ?>">
        <input type = "hidden" name = "lang" value = "<?php echo care2x_h($lang) ?>">
        <input type = "hidden" name = "winid" value = "<?php echo care2x_h($winid) ?>">
        <input type = "hidden" name = "station" value = "<?php echo care2x_h($station) ?>">
        <input type = "hidden" name = "yr" value = "<?php echo care2x_h($yr) ?>">
        <input type = "hidden" name = "mo" value = "<?php echo care2x_h($mo) ?>">
        <input type = "hidden" name = "dy" value = "<?php echo care2x_h($dy) ?>">
        <input type = "hidden" name = "dystart" value = "<?php echo care2x_h($dystart) ?>">
        <input type = "hidden" name = "monstart" value = "<?php echo care2x_h($monstart) ?>">
        <input type = "hidden" name = "yrstart" value = "<?php echo care2x_h($yrstart) ?>">
        <input type = "hidden" name = "dyname" value = "<?php echo care2x_h($dyname) ?>">
        <input type = "hidden" name = "dyidx" value = "<?php echo care2x_h($dyidx) ?>">
        <input type = "hidden" name = "pn" value = "<?php echo care2x_h($pn) ?>">
        <input type = "hidden" name = "edit" value = "<?php echo care2x_h($edit) ?>">
        <input type = "hidden" name = "sformat" value = "<?php echo care2x_h($sformat) ?>">
        <input type = "hidden" name = "mode" value = "save">

        <p>
        <?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?> &nbsp;&nbsp;
        &nbsp;&nbsp;

        <?php
        if ($saved):
        ?>

        <a href = "javascript: window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

        <?php
        else:
        ?>

        <a href = "javascript: window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDClose ?? ''))); ?> </a>

        <?php
        endif
        ?>
    </form>
</BODY>

</HTML>