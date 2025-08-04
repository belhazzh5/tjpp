<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="description" content="The Tunisian Journal of Plant Protection (TJPP) is an open access peer-reviewed journal 
of plant health sciences, published in English twice a year. It is hosted in the Tunisian institution of the agronomic research 
and higher education (IRESA). It is managed by a multi-disciplinary and multi-institutional Tunisian Editorial Board." />
<meta name="keywords" content="Tunisian Journal of Plant Protection, Tunisian, Journal, Plant, Protection, health, sciences,Tunisian institution,agronomic research,higher education,
   Editorial Board, Nasraoui Bouzid, Daami-Remadi Mejda, BelKadhi Mohamed Sadok, BenJamaâ Mohamed Lahbib, Bouhachem Sonia, Boulahia Synda, 
   Chaabane Hanène, Hamada Walid, Horrigue Najet, Mekki Mounir, Mnari-Hattab Monia, Rhouma Ali, tjpp, TJPP, " />
<link rel="icon" type="image/png" href="logo.png" />
<title>Tunisian Journal of Plant Protection &lt;&lt; TJPP &gt;&gt;</title>
<SCRIPT language="javascript"> 
<!-- 
var derniereModif=document.lastModified; 
var dateModif = new Date(derniereModif); 
var joursem = dateModif.getDay(); 
var jour = dateModif.getDate(); 
var mois=dateModif.getMonth(); 
var annee=dateModif.getYear(); 

var tabJours = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
var tabMois = new Array('01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12');
//--> 
</SCRIPT> 

<script>
function date_heure(id)
{
        date = new Date;
        annee = date.getFullYear();
        moi = date.getMonth();
        mois = new Array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
        j = date.getDate();
        jour = date.getDay();
        jours = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
        h = date.getHours();
        if(h<11)
        {
                h = "0"+h;
        }
        m = date.getMinutes();
        if(m<11)
        {
                m = "0"+m;
        }
        s = date.getSeconds();
        if(s<11)
        {
                s = "0"+s;
        }
        resultat = jours[jour]+' '+j+' '+mois[moi]+' '+annee+' '+h+':'+m+':'+s;
        document.getElementById(id).innerHTML = resultat;
        setTimeout('date_heure("'+id+'");','1000');
        return true;
}
</script>
<script>
function visibilite(thingId)
{
 var i;
 var targetElement;
 for(i=1; i<=11;i++){
  targetElement = document.getElementById("divid" + i) ;
  targetElement.style.display = "none" ;
 }
 targetElement = document.getElementById("divid" + thingId) ;
 targetElement.style.display = "" ;
}
</script>

<script>
function cacher()
 var i;
 var targetElement;
 for(i=1; i<=11;i++){
  targetElement = document.getElementById("divid" + i) ;
  targetElement.style.display = "none" ;
 }

</script>
<style type="text/css">
html, body {
 margin:0;
 margin-top:0;
 margin-right:0;
 margin-bottom:0;
 margin-left:0;
 padding:0;
 padding-bottom:0;
 padding-left:0;
 padding-right:0;
 padding-top:0;
 
 }
<!--
body {
	background-image:  url();
}
   <!--
    .Rouge:link{color: #0C9C07;}
   .Rouge:visited{color: #0C9C07;}
   .Rouge:active{color: #ffaa00;}
   .Rouge:hover{color: #ffaa00;}

   .menuP:link{color: #6B9C06;}
   .menuP:visited{color: #000044;}
   .menuP:active{color: #6B9C06;}
   .menuP:hover{color: #0088ff;}

.horizontal {
	background-color:#026EB7;
	-moz-border-radius:28px;
	-webkit-border-radius:28px;
	border-radius:28px;
	border:1px solid #026EB7;
	display:inline-block;
	cursor:pointer;
	color:#FFCC2A;
	font-family:Arial;
	font-size:13px;
	font-weight:bold;
    padding:3px 11px;
	text-decoration:none;
	text-shadow:0px 1px 0px #2f6627;
}
.horizontal:hover {
	background-color:#FFCC2A;
	-moz-border-radius:28px;
	-webkit-border-radius:28px;
	border-radius:28px;
	border:1px solid #FFCC2A;
	display:inline-block;
	cursor:pointer;
	color:#026EB7;
	font-family:Arial;
	font-size:13px;
	font-weight:bold;
    padding:3px 11px;
	text-decoration:none;
	text-shadow:0px 1px 0px #2f6627;
}

.horizontal:active {
	position:relative;
	top:1px;
}

.myBtton {
	-moz-box-shadow: -3px 0px 25px -1px #1564ad;
	-webkit-box-shadow: -3px 0px 25px -1px #1564ad;
	box-shadow: -3px 0px 25px -1px #1564ad;
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #79bbff), color-stop(1, #378de5));
	background:-moz-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-webkit-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-o-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-ms-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:linear-gradient(to bottom, #76C04F 5%, #378de5 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#79bbff', endColorstr='#378de5',GradientType=0);
	background-color:#76C04F;
	-moz-border-radius:14px;
	-webkit-border-radius:14px;
	border-radius:14px;
	border:1px solid #76C04F;
	display:inline-block;
	cursor:pointer;
	color:#ffffff;
	font-family:Arial;
	font-size:12px;
	font-weight:bold;
	padding:4px 6px;
	text-decoration:none;
	text-shadow:0px 0px 0px #528ecc;
}
.myBtton:hover {
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #378de5), color-stop(1, #79bbff));
	background:-moz-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-webkit-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-o-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-ms-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:linear-gradient(to bottom, #378de5 5%, #79bbff 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#378de5', endColorstr='#79bbff',GradientType=0);
	background-color:#76C04F;
}
.myBtton:active {
	position:relative;
	top:1px;
}

.myButton2 {
	background-color:#FFCC2A;
	border:1px solid #FFCC2A;
	-moz-border-radius:42px;
	-webkit-border-radius:42px;
	border-radius:42px;
	display:inline-block;
	cursor:pointer;
	color:#026EB7;
	font-family:Arial;
	font-size:13px;
	font-weight:bold;
    padding:3px 11px;
	width: 157px;
	height: 18px;
	text-decoration:none;
	text-shadow:0px 0px 0px #ffee66;
	}
.myButton2:hover {
	background-color:#026EB7;
	-moz-border-radius:28px;
	-webkit-border-radius:28px;
	border-radius:28px;
	border:1px solid #026EB7;
	display:inline-block;
	cursor:pointer;
	color:#FFCC2A;
	font-family:Arial;
	font-size:13px;
	font-weight:bold;
    padding:3px 11px;
	text-decoration:none;
	text-shadow:0px 1px 0px #2f6627;
}
.myButton2:active {
	position:relative;
	top:1px;
}

.myButton {
	-moz-box-shadow:inset -5px 14px 8px -1px #fff6af;
	-webkit-box-shadow:inset -5px 14px 8px -1px #fff6af;
	box-shadow:inset -5px 14px 8px -1px #fff6af;
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #ffec64), color-stop(1, #ffab23));
	background:-moz-linear-gradient(top, #ffec64 5%, #ffab23 100%);
	background:-webkit-linear-gradient(top, #ffec64 5%, #ffab23 100%);
	background:-o-linear-gradient(top, #ffec64 5%, #ffab23 100%);
	background:-ms-linear-gradient(top, #ffec64 5%, #ffab23 100%);
	background:linear-gradient(to bottom, #ffec64 5%, #ffab23 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffec64', endColorstr='#ffab23',GradientType=0);
	background-color:#FFCC2A;
	-moz-border-radius:42px;
	-webkit-border-radius:42px;
	border-radius:42px;
	display:inline-block;
	cursor:pointer;
	color:#077f04;
	font-family:Arial;
	font-size:13px;
	font-weight:bold;
    padding:3px 11px;
	width: 157px;
	height: 18px;
	text-decoration:none;
	text-shadow:0px 0px 0px #ffee66;
	}
.myButton:hover {
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #ffab23), color-stop(1, #ffec64));
	background:-moz-linear-gradient(top, #ffab23 5%, #ffec64 100%);
	background:-webkit-linear-gradient(top, #ffab23 5%, #ffec64 100%);
	background:-o-linear-gradient(top, #ffab23 5%, #ffec64 100%);
	background:-ms-linear-gradient(top, #ffab23 5%, #ffec64 100%);
	background:linear-gradient(to bottom, #ffab23 5%, #ffec64 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffab23', endColorstr='#ffec64',GradientType=0);
	background-color:#FFFFFF;
}
.myButton:active {
	position:relative;
	top:1px;
}
.Style1 {
	font-size:22px;
	color: #077F04;
	font-weight: bold;
	font-family:Tahoma;
	}

.Style4 {
	font-family: Tahoma;
	font-size:14px;}
.Style04 {
	font-family: Tahoma;
	font-size:18px;}

.Style05 {
	font-family: Tahoma;
	font-size:20px;}


.Style40 {font-family: Tahoma;font-size:20px;font-weight: bold;}

.Style10 {font-size: medium;}

.Style12 {
	font-size:13px;
	color: #FFFFFF;
	font-weight: bold;
	font-family: Tahoma;
}

.Style14 {
	font-family: Tahoma;
	color: #FFFFFF; 
}

.Style16 {
	font-family: Tahoma;
	color: #FFFFFF;
	font-weight: bold;
}
.retrait1 {
text-indent: 20pt;
margin-left: 10px;
margin-right:10px;
margin-bottom: 0.3cm;
margin-top: 0.3cm;
}

.retrait2 {
margin-left:50px;
}
.retrait3 {
text-indent: 20pt;
margin-left: 10px;
}
.retrait4 {
margin-left:20px;
}

.retrait5 {
text-indent: 20pt;
margin-left: 10px;
margin-right:10px;
}
.retrait6 {
margin-left: 10px;
margin-right:10px;
}


.Style41 {font-family: Tahoma}
.Style43 {font-size: 16px}
.Style44 {font-weight: bold; font-family:Tahoma; color: #077F04;}
.Style45 {color: #990000}

.Style46 {font-size: 28px}
.Style47 {
	font-size: 18px;
	font-weight: bold;
}
.ital {font-style:italic;}
</style>

</head>

<body>
<table width="975" border="0" align="center" background="f1.png">
  <tr width="975" valign="top">
    <td height="162" colspan="5" align="center" valign="top"><div align="left"></div>      
    <div align="left"><img src="bannieref.png" width="974" height="160" border="0"></div></td>
  </tr>
  <tr valign="top">
    <td width="203" rowspan="7" align="center" valign="top" background="bandeG.png">
	  	  <div align="center">	  	    <br>            
   			<span class="Style12">
  		    <span id="date_heure"></span>
            <script type="text/javascript">window.onload = date_heure('date_heure');</script>
            </span>			
<br>
<br>
             <a href="EditorialBoard.php" class="myButton2" onClick="javascript:visibilite('1');">Editorial Board</a>
			  <br>
  	      	  <br>
	  	      <a href="EvaluationReviewers.php"  class="myButton2" onClick="javascript:visibilite('2');">Evaluation Reviewers</a>	
	  	      <br>
	  	      <br>
	  	      <a href="SiteWeb/InstructionsAuthors.pdf" target="_blank" class="myButton2">Instructions to Authors</a>	
	  	      <br>
  	          <br>
	  	      <a href="EvaluationProcess.php"  class="myButton2" onClick="javascript:visibilite('3');">Evaluation Process</a>	
              <br>
              <br>
              <a href="PaperSubmission.php"  class="myButton2" onClick="javascript:visibilite('4');">Paper Submission</a> 
    	      <br>
              <br>
              <a href="ObjectivePolicy.php"  class="myButton2" onClick="javascript:visibilite('11');">Objective & Policy</a> 
    </div>
	<br>
	<br>        	
	<span class="Style12"> Number of visits : </span>
	<br>

<script type="text/javascript" src="http://counter3.01counter.com/private/countertab.js?c=2dfda4eb8c638562b6a7e04134d52153"></script>
<noscript><a href="http://www.compteurdevisite.com" title="compteur visiteur html"><img src="http://counter3.01counter.com/private/compteurdevisite.php?c=2dfda4eb8c638562b6a7e04134d52153" border="0" title="compteur visiteur html" alt="compteur visiteur html"></a>
</noscript>
        	<br>
   	  <br>
<span class="Style16">	<br>
- Current Issue - </span> <br>
<a href="/SiteWeb/CurrentIssue/TJPP17-1/TJPP17-1.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP17-1/coverPage17-1.png" width="100" height="141" border="0"></a> <br>
<br>
<br>
<span class="Style16">- Previous Issue - </span> <br> 
<a href="/SiteWeb/CurrentIssue/TJPP16-2/TJPP16-2.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP16-2/coverPage16-2.png" width="100" height="141" border="0"></a> <br>

<br>
<br> 
<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0"> <br>
<br>
<br>
<span class="Style12"> Last update : June  2022 </span>

	<br></td>


    <td colspan="4"  width="772" valign="top" align="center">&nbsp;</td>
  </tr>
 
  <tr>
     <td height="19" colspan="4"  width="772" valign="top" align="center">
<a href="http://www.tjpp.tn/" class="horizontal" onClick="javascript:visibilite('5');">Home Page</a>
<a href="CurrentIssue.php" class="horizontal" onClick="javascript:visibilite('6');">Current Issue</a>
<a href="CurrentEditorial.php" class="horizontal" onClick="javascript:visibilite('7');">Current Editorial</a>
<a href="RecentNews.php" class="horizontal" onClick="javascript:visibilite('8');">Events</a>
<a href="RecentDoctorates.php" class="horizontal" onClick="javascript:visibilite('9');">Recent Doctorates</a>
<a href="PreviousIssues.php" class="horizontal" onClick="javascript:visibilite('10');">Previous Issues</a>
  </td>
  </tr>
  <tr valign="top">
    <td valign="top" height="1052" width="772" colspan="4" >

<div id="divid10"><br>
<p align="center" class="Style1"><u>- Previous Issues -</u></p>

<p><h3 align="center"style="font-family:Arial;color:#03F;"> Tunisian Journal of Plant Protection (TJPP) </h3>

</p>
 
  <br>
<p class="Style10 Style4 retrait2"><strong><strong>32) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP16-2/TJPP32ListPapers.pdf" target="_blank"><strong> Vol. 16, No. 2, December 2021</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>31) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP16-1/TJPP31ListPapers.pdf" target="_blank"><strong> Vol. 16, No. 1, June 2021</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>30) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP15-2/TJPP30ListPapers.pdf" target="_blank"><strong> Vol. 15, No. 2, December 2020</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>29) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP15-1/TJPP29ListPapers.pdf" target="_blank"><strong> Vol. 15, No. 1, June 2020</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>28) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP14-2/TJPP28ListPapers.pdf" target="_blank"><strong> Vol. 14, No. 2, December 2019</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>27) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP14-1/TJPP27ListPapers.pdf" target="_blank"><strong> Vol. 14, No. 1, June 2019</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong><strong>26) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP13-2/TJPP25ListPapers.pdf" target="_blank"><strong> Vol. 13, No. 2, December 2018</strong></a> </strong></p>
<p class="Style10 Style4 retrait2"><strong>25) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP13-1/TJPP25ListPapers.pdf" target="_blank"><strong> Vol. 13, No. 1, June 2018</strong></a> </p>
<p class="Style10 Style4 retrait2"><strong>SI) TJPP, </strong><a href="/SiteWeb/PreviousIssues/TJPP13si/TJPP25siListPapers.pdf" target="_blank"><strong> Vol. 13, SI, March 2018</strong></a> </p>
<p class="Style10 Style4 retrait2"><strong>24) TJPP, </strong><a href="SiteWeb/PreviousIssues/TJPP12-2/TJPP24ListPapers.pdf" target="_blank"><strong> Vol. 12, No. 2, December 2017</strong></a> </p>
<p class="Style10 Style4 retrait2"><strong>23) TJPP, </strong><a href="SiteWeb/PreviousIssues/TJPP12-1/TJPP23ListPapers.pdf" target="_blank"><strong>Vol. 12, No. 1 , June 2017 </strong></a> </p>
<p class="Style10 Style4 retrait2"><strong>SI) TJPP, <a href="SiteWeb/PreviousIssues/TJPP12si/TJPPsiListPapers.pdf" target="_blank">Vol. 12, SI, Mars 2017 </a><br>
        <br>
    </strong>
      <strong>22) TJPP, <a href="SiteWeb/PreviousIssues/TJPP11-2/TJPP22ListPapers.pdf" target="_blank">Vol. 11, No. 2, Decembre 2016 </a><br>
      <br>
      </strong>
      <strong>21) TJPP, <a href="SiteWeb/PreviousIssues/TJPP11-1/TJPP21ListPapers.pdf" target="_blank">Vol. 11, No. 1, June 2016 </a><br>
      <br>
      </strong>
      <strong>20) TJPP, <a href="SiteWeb/PreviousIssues/TJPP10-2/TJPP20ListPapers.pdf" target="_blank">Vol. 10, No. 2, December 2015 </a><br>
      <br>
      </strong>
      <strong>19) TJPP, <a href="SiteWeb/PreviousIssues/TJPP10-1/TJPP19ListPapers.pdf" target="_blank">Vol. 10, No. 1, June 2015  </a><br>
      <br>
      </strong>
      <strong>18) TJPP, <a href="SiteWeb/PreviousIssues/TJPP9-2/TJPP18ListPapers.pdf" target="_blank">Vol. 9, No. 2, December 2014  </a><br>
      <br>
      </strong>
      <strong>17) TJPP, <a href="SiteWeb/PreviousIssues/TJPP9-1/TJPP17ListPapers.pdf" target="_blank">Vol. 9, No. 1, June 2014  </a><br>
      <br>
      </strong>
      <strong>16) TJPP, <a href="SiteWeb/PreviousIssues/TJPP8-2/TJPP16ListPapers.pdf" target="_blank">Vol. 8, No. 2, December 2013 </a><br>
      <br>
      </strong>
      <strong>15) TJPP, <a href="SiteWeb/PreviousIssues/TJPP8-1/TJPP15ListPapers.pdf" target="_blank">Vol. 8, No. 1, June 2013  </a><br>
      <br>
      </strong>
      <strong>14) TJPP, <a href="SiteWeb/PreviousIssues/TJPP7-2/TJPP14ListPapers.pdf" target="_blank">Vol. 7, No. 2, December 2012  </a><br>
      <br>
      </strong>
      <strong>13) TJPP, <a href="SiteWeb/PreviousIssues/TJPP7-1/TJPP13ListPapers.pdf" target="_blank">Vol. 7, No. 1, June 2012  </a><br>
      <br>
      </strong>
      <strong>12) TJPP, <a href="SiteWeb/PreviousIssues/TJPP6-2/TJPP12ListPapers.pdf" target="_blank">Vol. 6, No. 2, December 2011  </a><br>
      <br>
      </strong>
      <strong>11) TJPP, <a href="SiteWeb/PreviousIssues/TJPP6-1/TJPP11ListPapers.pdf" target="_blank">Vol. 6, No. 1, June 2011 </a><br>
      <br>
      </strong>
      <strong>10) TJPP, <a href="SiteWeb/PreviousIssues/TJPP5-2/TJPP10ListPapers.pdf" target="_blank">Vol. 5, No. 2, December 2010  </a><br>
      <br>
      </strong>
      <strong>9) TJPP,  <a href="SiteWeb/PreviousIssues/TJPP5-1/TJPP09ListPapers.pdf" target="_blank">Vol. 5, No. 1, June 2010  </a><br>
      <br>
      </strong>
      <strong>8) TJPP, <a href="SiteWeb/PreviousIssues/TJPP4-2/TJPP08ListPapers.pdf" target="_blank">Vol. 4, No. 2, December 2009  </a><br>
      <br>
      </strong>
      <strong>7) TJPP, <a href="SiteWeb/PreviousIssues/TJPP4-1/TJPP07ListPapers.pdf" target="_blank">Vol. 4, No. 1, June 2009 </a><br>
      <br>
      </strong>
      <strong>6) TJPP, <a href="SiteWeb/PreviousIssues/TJPP3-2/TJPP06ListPapers.pdf" target="_blank">Vol. 3, No. 2, December 2008 </a><br>
      <br>
      </strong>
      <strong>5) TJPP, <a href="SiteWeb/PreviousIssues/TJPP3-1/TJPP05ListPapers.pdf" target="_blank">Vol. 3, No. 1, June 2008</a><br>
      <br>
      </strong>
      <strong>4) TJPP, <a href="SiteWeb/PreviousIssues/TJPP2-2/TJPP04ListPapers.pdf" target="_blank">Vol. 2, No. 2, December 2007 </a> <br>
      <br>
      </strong>
      <strong>3) TJPP, <a href="SiteWeb/PreviousIssues/TJPP2-1/TJPP03ListPapers.pdf" target="_blank">Vol. 2, No. 1, June 2007 </a> <br>
      <br>
      </strong>
      <strong>2) TJPP, <a href="SiteWeb/PreviousIssues/TJPP1-2/TJPP02ListPapers.pdf" target="_blank">Vol. 1, No. 2, December 2006 </a><br>
      <br>
      </strong>
      <strong>1) TJPP, <a href="SiteWeb/PreviousIssues/TJPP1-1/TJPP01ListPapers.pdf" target="_blank">Vol. 1, No. 1, June 2006 </a></strong></p>
<p class="Style10 Style4 retrait2">&nbsp;</p>
</div>

</td>
  </tr>
      <td width="229" height="27" valign="top"> <div align="left"><a href="http://www.tjpp.tn/" class="myBtton" target="_blank">Website : http://www.tjpp.tn</a> </div></td>
      <td width="279" valign="top"><div align="center"><img src="follow.jpg" width="77" height="25" border="0" usemap="#Map2"></div></td>
      <td width="252" align="right" valign="top"> <div align="right"><a href="mailto:tjpp@iresa.tn" class="myBtton">Email : tjpp@iresa.tn</a></div></td>
</table>
<map name="Map2">
  <area shape="rect" coords="0,2,25,23" href="https://www.facebook.com/Tunisian-Journal-of-Plant-Protection-TJPP-1831592917115868/?notif_t=page_fan&notif_id=1483472966012525" target="_blank" alt="Follow us on Facebook">
  <area shape="rect" coords="27,1,50,23" href="https://twitter.com/TunisianJPP?lang=fr" target="_blank">
  <area shape="rect" coords="53,1,76,23" href="https://www.linkedin.com/groups/7404912" target="_blank">
</map>
</body>
</html>
