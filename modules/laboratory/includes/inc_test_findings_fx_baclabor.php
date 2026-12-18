<?php
# Stage 3: include fragment - deny direct web access.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { http_response_code(403); exit; }


/**
*  processFindings() processes the variables' contents based on the indexes 
* and concatenate them into one single string
*  param $tag = array of indexes for selecting the group of variables (reference call)
*  param $offset = determines which part of the array element should be used: 0 = the index;  1= the value
*  & return = concatenated string (reference return)
*/
function processFindings(&$indx,$offset=0)
{
   global $_POST ;
   
   $ret_str=''; 
    
   if($offset)
   {
      foreach($indx as $x=>$v)
	  {	
	    if(isset($_POST[$v]) && ($_POST[$v] ?? ''))
		{
		  if($ret_str=='') $ret_str=$v.'=1';
		    else $ret_str.='&'.$v.'=1';
		}
	   }
	}
	else
	{
      foreach($indx as $x=>$v)
	  {	
	    if(isset($_POST[$x]) && ($_POST[$x] ?? ''))
		{
		  if($ret_str=='') $ret_str=$x.'=1';
		    else $ret_str.='&'.$x.'=1';
		}
	  }
    }
   
   return $ret_str;
}
