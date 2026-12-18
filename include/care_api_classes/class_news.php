<?php
/**
* @package care_api
*/
/**
*/
require_once($root_path.'include/care_api_classes/class_core.php');
/**
*  News methods.
*  Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance
* @author Elpidio Latorilla
* @version beta 1.0.08
* @copyright 2002,2003,2004,2005,2005 Elpidio Latorilla
* @package care_api
*/
class News extends Core {
	/**
	* Table name for news articles
	* @var string
	*/
	var $tb='care_news_article'; // table name
	/**
	* Buffer for sql query results.
	* @var adodb record object
	*/
	var $result;
	/**
	* Buffer for row returned by adodb's FetchRow() method
	* @var array
	*/
	var $row;
	/**
	* Universal buffer
	* @var mixed
	*/
	var $buffer;
	/**
	* Healine numbers
	* @var array
	*/
	var $headnrs=array();

	/**
	* Constructor
	*/
	function __construct(){
		$this->coretable=$this->tb;
	}
	/**
	* Gets a news item based on its primary key number.
	*
	* @param int  Record key number
	* @param string  Field name whose content should be fetched
	* @return mixed string or boolean
	*/
	function getItem($nr=0,$item='')  {
	    global $db;

	    if(!$nr||empty($item)) return false;
	    if(!in_array($item,array('nr','lang','dept_nr','category','status','title','preface','body','pic_mime','art_num','head_file','main_file','pic_file','author','submit_date','encode_date','publish_date','modify_id','modify_time','create_id','create_time'),true)) return false;
	    if ($this->result=$db->Execute("SELECT `$item` FROM $this->tb WHERE nr=?",array((int)$nr))) {
		    if ($this->result->RecordCount()) {
		        $this->row=$this->result->FetchRow();
			    return is_array($this->row) ? ($this->row[$item] ?? false) : false;
			} else {
			    return false;
			}
		} else {
		    return false;
		}
	}
	/**
	* Gets the title of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getTitle($nr=0) {

	    if ($this->buffer=$this->getItem($nr,'title')) return $this->buffer;
			return false;
	}
	/**
	* Gets the preface (leading summary) of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getPreface($nr=0) {

	    if ($this->buffer=$this->getItem($nr,'preface')) return $this->buffer;
			return false;
	}
	/**
	* Gets the body of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getBody($nr) {

	    if ($this->buffer=$this->getItem($nr,'body')) return $this->buffer;
			return false;
	}
	/**
	* Gets the author of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getAuthor($nr) {

	    if ($this->buffer=$this->getItem($nr,'author')) return $this->buffer;
			return false;
	}
	/**
	* Gets the publication date of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getPublishDate($nr) {

	    if ($this->buffer=$this->getItem($nr,'publish_date')) return $this->buffer;
			return false;
	}
	/**
	* Gets submission date of the news based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getSubmitDate($nr) {

	    if ($this->buffer=$this->getItem($nr,'submit_date')) return $this->buffer;
			return false;
	}
	/**
	* Gets file extension (mime type) of the image accompanying the news article based on its primary key number.
	*
	* @param int  Record's key number
	* @return mixed string or boolean
	*/
	function getPicMime($nr) {

	    if ($this->buffer=$this->getItem($nr,'pic_mime')) return $this->buffer;
			return false;
	}
	/**
	* Gets  the news article based on its primary key number.
	*
	* The returned array contains the news data with the following index keys:
	* - nr = record's primary number
	* - title = news title
	* - preface = news preface or leading summary
	* - body = article body
	* - pic_mime = image file extension (mime type)
	* - art_num = layout order number 1 - 5
	* - author = author
	* - publish_date = publication date
	* - submit_date = submission date
	*
	* @param int  Record's key number
	* @return mixed array or boolean
	*/
	function getNews($nr) {
	    global $db;

	    //$this->sql="SELECT nr,title,preface,body,pic_mime,art_num,author,publish_date,submit_date FROM $this->tb WHERE nr=$nr";
	    $this->sql="SELECT * FROM $this->tb WHERE nr=?";
	    if ($this->result=$db->Execute($this->sql,array((int)$nr))) {
		    if ($this->result->RecordCount()) {
		        return $this->result->FetchRow();
			} else {
			    return false;
			}
		} else {
		    return false;
		}
	}
	/**
	* Gets  news articles of a department for preview purposes.
	*
	* The returned array contains the news data with the following index keys:
	* - nr = record's primary number
	* - title = news title
	* - preface = news preface or leading summary
	* - body = article body
	* - pic_mime = image file extension (mime type)
	*
	* @param int  Department number. e.g. 1 = news headlines
	* @param int  Number or articles returned
	* @return mixed 2 dimensional array or boolean
	*/
	function getHeadlinesPreview($dept_nr=0,$count=0) {
	    global $db;
		$today=date('Y-m-d');
		$this->buffer=array(); $this->headnrs=array();
		$moderate=(defined('MODERATE_NEWS') && MODERATE_NEWS==1) ? " AND status<>'pending'" : '';
		for($i=1;$i<=(int)$count;$i++)
		{
		    foreach(array('=','<') as $op){
				$this->sql="SELECT nr,title,preface,body,pic_mime,pic_file FROM $this->tb WHERE dept_nr=? AND art_num=? AND publish_date $op ?$moderate ORDER BY create_time DESC";
				if($this->result=$db->Execute($this->sql,array((int)$dept_nr,$i,$today))) {
				    if($this->rec_count=$this->result->RecordCount()) {
					    $row=$this->result->FetchRow();
					    if(is_array($row)){ $this->buffer[$i]=$row; $this->headnrs[$i]=$row['nr'] ?? null; }
					    break;
					}
				}
		    }
		}
		return !empty($this->buffer) ? $this->buffer : false;
	}
	/**
	* Gets  archived news articles of a department.
	*
	* The returned adodb record object containts rows of arrays sorted in descending creation time.
	* Each array contains the news data with the following index keys:
	* - nr = record's primary number
	* - title = news title
	* - preface = news preface or leading summary
	* - author = author
	* - publish_date = publication date
	* - submit_date = submission date
	*
	* @param int  Department number. e.g. 1 = news headlines
	* @param array Headlines preview record numbers
	* @return mixed adodb record object or boolean
	*/
	function getArchiveList($dept_nr=0,&$heads=null) {
	    global $db;
		if(!$dept_nr) return false;
		$params=array((int)$dept_nr);
		$exclude='';
		foreach((array)$this->headnrs as $v){ $exclude.=' AND nr<>?'; $params[]=(int)$v; }
		$params[]=(int)$dept_nr;
		$this->sql="SELECT nr,title,preface,author,publish_date,submit_date FROM $this->tb WHERE ((dept_nr=?$exclude) OR (dept_nr=? AND art_num=5))";
        if(defined('MODERATE_NEWS') && MODERATE_NEWS==1) $this->sql.=" AND status<>'pending'";
        $this->sql.=" ORDER BY create_time DESC";
	    if($this->res['gal']=$db->Execute($this->sql,$params)) {
            if($this->rec_count=$this->res['gal']->RecordCount()) return $this->res['gal'];
			    else return false;
	    }
	    return false;
	}
	/**
	* Gets department news articles' information.
	*
	* The returned adodb record object contains rows of arrays sorted in descending creation time.
	* Each array contains the news data with the following index keys:
	* - nr = record's primary number
	* - title = news title
	* - author = author
	* - publish_date = publication date
	* - submit_date = submission date
	*
	* @param int  Department number. e.g. 1 = news headlines
	* @return mixed adodb record object or boolean
	*/
	function getList($dept_nr=0) {
	    global $db;
		if(!$dept_nr) return false;
        $sql_archive="SELECT nr,title,author,publish_date,submit_date FROM $this->tb WHERE dept_nr=?";
        if(defined('MODERATE_NEWS') && MODERATE_NEWS==1) $sql_archive.=" AND status<>'pending'";
        $sql_archive.=" ORDER BY create_time DESC";
	    if($this->result=$db->Execute($sql_archive,array((int)$dept_nr))) {
            if($this->result->RecordCount()) return $this->result;
			    else return false;
	    }
	    return false;
	}
	/**
	* Gets department's news information with preface text and image.
	*
	* The returned adodb record object contains rows of arrays sorted in descending creation time.
	* Each array contains the news data with the following index keys:
	* - nr = record's primary number
	* - title = news title
	* - preface = news preface or leading summary
	* - pic_mime = image file extension (mime type)
	* - author = author
	* - publish_date = publication date
	* - submit_date = submission date
	*
	* The insert ID will be returned when save is successful, else FALSE.
	*
	* @param int  Department number. e.g. 1 = news headlines
	* @return mixed integer or boolean
	*/
	function getShortPreviewList($dept_nr=0) {
	    global $db;
		if(!$dept_nr) return false;
        $sql_archive="SELECT nr,title,preface,pic_mime,author,publish_date,submit_date FROM $this->tb WHERE dept_nr=?";
        if(defined('MODERATE_NEWS') && MODERATE_NEWS==1) $sql_archive.=" AND status<>'pending'";
        $sql_archive.=" ORDER BY create_time DESC";
	    if($this->result=$db->Execute($sql_archive,array((int)$dept_nr))) {
            if($this->result->RecordCount()) return $this->result;
			    else return false;
	    }
	    return false;
	}
	/**
	* Saves news article.
	*
	*  The news article and supporting data must be passed by reference with an associative array.
	* The data must be packed in the array with the following index keys:
	* - category = category number
	* - title = news title
	* - preface = news preface or leading summary
	* - body =  news body
	* - pic_mime = image file extension (mime type)
	* - art_num = article layout (order) number, 1 - 5
	* - author = author
	* - publish_date = publication date
	*
	* @param int  Department number. e.g. 1 = news headlines
	* @return mixed adodb record object or boolean
	*/
	function saveNews($dept_nr=0, &$news) {
	    global $db, $lang, $_SESSION;
		if(!$dept_nr || !is_array($news)){
			$this->error_msg="No department number supplied!";
			return FALSE;
		}
		$user=(string)($_SESSION['sess_user_name'] ?? '');
		$this->sql="INSERT INTO $this->tb (lang,dept_nr,category,title,preface,body,pic_mime,art_num,pic_file,author,submit_date,publish_date,modify_id,create_id,create_time) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$params=array((string)($lang ?? 'en'),(int)$dept_nr,
			(string)($news['category'] ?? ''),(string)($news['title'] ?? ''),
			(string)($news['preface'] ?? ''),(string)($news['body'] ?? ''),
			(string)($news['pic_mime'] ?? ''),(int)($news['art_num'] ?? 0),
			(string)random_int(1,2147483647),(string)($news['author'] ?? ''),
			date('Y-m-d H:i:s'),(string)($news['publish_date'] ?? ''),
			$user,$user,date('YmdHis'));
		if($this->Transact($this->sql,$params)) {
			return $this->LastInsertPK('nr',$db->Insert_ID());
		} else {return false;}
	}

}
?>
