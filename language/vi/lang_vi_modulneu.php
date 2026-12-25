<?PHP

//Variablen allgemein
$LDja="    Có    ";
$LDnein="  Không  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = 'Tạo';
$LD_sub_NeuesModulAnlegenTxt= "tạo mô-đun mới với mặc định của riêng bạn";
$LD_Hinweise="tham chiếu";
$LD_HinweiseTxt="tham chiếu cho việc cấp đăng nhập trong mô-đun mới";


//Variablen fuer edv_modul_neu.php
$modul_titel="Tiêu đề mô-đun mới:";
$menue_eintrag_ja="Có nên tạo mục trong menu chuẩn (giá trị chuẩn) không.";
$menue_eintrag_nein="Không, cảm ơn, không tạo mục. Menu phụ của mô-đun khác sẽ được tạo thủ công.";
$modulanlegen="tạo mô-đun";
$LD_menufolge_txt1="Vui lòng chọn vị trí bạn muốn chèn mục cho mô-đun mới.";
$LD_menufolge_txt2="nếu không thay đổi, mặc định là cuối menu.";
$LD_automatic="tự động";
$LD_stelle="vị trí";
$LD_weiter="trang tiếp...";
$LD_mit_untermenu="Đánh dấu trường này nếu bạn dự định tạo nhiều hơn một menu phụ, một tập tin với menu phụ để dễ mở rộng sẽ được tạo tự động.";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="Bạn đã nhập nhiều hơn một từ hoặc ký tự khoảng trắng. Điều đó không được phép. Nên giữ phiên bản rút gọn. Nhấn \"Không\" để thay đổi mục nhập.";
$fehleingabe="Không cho phép tên mô-đun trống.";
$kontrollmeldung_1="Tên mới của mô-đun sẽ là:";
$kontrollmeldung_2="gọi là";
$kontrollmeldung_3="Tạo mô-đun với tiêu đề hiển thị ở trên?";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="Vui lòng nhấn \"tiếp tục\" để tạo tập tin chính. Cần thêm một số thông tin.";
$wichtige_info="Nhấn vào đây để xem lời khuyên quan trọng về điều chỉnh các tập tin \"Modulname\"-main-pass.php và test_person_search.php";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="Vui lòng chọn. Nếu không thay đổi gì, mô-đun dựa trên bệnh nhân sẽ được tạo.";
$haken_info="Mô-đun dựa trên bệnh nhân. Khi khởi động, bạn có thể chọn số bệnh nhân.";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="chỉnh sửa bảng hiện có bằng dbForm (nhập tên vào trường bên dưới)";
$LD_wahl2="Gửi CREATE TABLE STATEMENT (truy vấn mặc định được cho trong trường biên tập)";
//$LD_wahl3=" Load a DB-designer-file into MySQL (import function)";
$LD_wahl3="Không thay đổi nữa BÂY GIỜ, tạo tập tin trống.";
$setback_fields="Đặt lại các trường";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="chỉ định tên bảng";
$nenne_tabelle2="<strong>(giống như trong trường ghi chú!)</strong>";
$nenne_suchfeld="chỉ định trường tìm kiếm (thường là \"id\")";
$nenne_tab_bezeichner="chỉ định tên chuỗi cho tiêu đề bảng";
$nenne_anzeigefeld="chỉ định trường hiển thị trong danh sách tìm kiếm (ví dụ tên/họ)";
$nenne_server="chỉ định máy chủ cơ sở dữ liệu";
$fertig="tạo bảng và hoàn tất mô-đun $ModulNeuBez.";

//Variablen fuer radio1_memofeld.php
$infoline="Thay đổi bảng mẫu theo ý bạn.</br>";

//Variablen fuer editsql.php
$sql_meldung="Chuỗi SQL sau đã được thực thi trong cơ sở dữ liệu của bạn.";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="Các biến root_path hoặc MoulNeuBez trống. Không thể lấy đường dẫn đích.";
$err_keinpfad="Dừng. Đường dẫn không tồn tại. Đây là lỗi từ tập tin inc_datei_array.php.";
$err_mainpass_copy="Sao chép tập tin main-pass thất bại!";
$err_kopieren="Đã xảy ra lỗi khi sao chép ";
$err_fehlgeschlagen=" .<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="Chúc mừng, mô-đun <strong> $ModulNeuBez</strong>đã hoàn tất.";


?>
