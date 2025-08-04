<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="description" content="The Tunisian Journal of Plant Protection (TJPP) is an open access peer-reviewed journal 
of plant health sciences, published in English twice a year. It is hosted in the Tunisian institution of the agronomic research 
and higher education (IRESA). It is managed by a multi-disciplinary and multi-institutional Tunisian Editorial Board." />
<meta name="keywords" content="Tunisian Journal of Plant Protection, Tunisian, Journal, Plant, Protection, health, sciences,Tunisian institution,agronomic research,higher education,
   Editorial Board, Nasraoui Bouzid, Daami-Remadi Mejda, BelKadhi Mohamed Sadok, BenJama� Mohamed Lahbib, Bouhachem Sonia, Boulahia Synda, 
   Chaabane Han�ne, Hamada Walid, Horrigue Najet, Mekki Mounir, Mnari-Hattab Monia, Rhouma Ali, tjpp, TJPP, " />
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
.Style48 {text-indent: 20pt; margin-left: 10px; margin-right: 10px; margin-bottom: 0.3cm; margin-top: 0.3cm; font-family: Tahoma; }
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
    <a href="/SiteWeb/CurrentIssue/TJPP13si/TJPP13-1.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP13si/coverPage13-1-2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>
	<span class="Style16">- Last Issue - </span> <br>
    <a href="/SiteWeb/TJPPsi2018/CurrentIssue/TJPPsi2018.pdf" target="_blank"><img src="/SiteWeb/TJPPsi2018/CurrentIssue/coverPagesi2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>	
	<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0">	<br>
	<br>
	<br>
    <span class="Style12"> Last update : August 2018            </span>
	

	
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

  <div class="Style43" id="divid1" style="display:none">
  <br>
  <p align="center" class="Style1"><u>- Editorial Board of TJPP -</u></p>
  <p class="Style14">&nbsp;</p>

  <p class="Style44 retrait6"><u><em><i>Editor-in-Chief </i></em>:</u> </p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Nasraoui, Bouzid</span>, INAT-University of Carthage, (<em>Plant Mycology</em>) </strong><a href="SiteWeb/EditorialBoard/NasraouiCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style44 retrait6"><u><em><br>Associate Editor-in-Chief </em>:</u> </p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Daami-Remadi, Mejda</span>, CRRHABChM-University of Sousse, (<em>Plant Mycology</em>) </strong><a href="SiteWeb/EditorialBoard/DaamiCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  
  <p class="Style44 retrait6"><u><em><br>Editors </em>:</u> </p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">BelKadhi, Mohamed Sadok</span>, CTCPG/IRAM-University of Gabes, (<em>Plant Protection</em>) </strong><a href="SiteWeb/EditorialBoard/BelKadhiCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">BenJama&acirc;, Mohamed Lahbib</span>, INRGREF-University of Carthage, (<em>Forest Entomology</em>) <a href="SiteWeb/EditorialBoard/BenJamaaCVtjpp.pdf" target="_blank">CV</a></strong></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Bouhachem, Sonia</span>, INRAT-University of Carthage, (<em>Entomology</em>) </strong><a href="SiteWeb/EditorialBoard/BouhachemCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Boulahia, Synda</span> , INAT-University of Carthage, (<em>Entomology</em>) </strong><a href="SiteWeb/EditorialBoard/SyndaCVTJPP.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Chaabane, Han&egrave;ne</span>, INAT-University of Carthage, (<em>Pesticide Science</em>) </strong><a href="SiteWeb/EditorialBoard/ChaabaneCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- </strong><span class="Style45"><strong>Hamada, Walid</strong></span><strong>, ESAK-University of Jendouba, (<em>Plant-Pathogen Interaction</em>) </strong><a href="SiteWeb/EditorialBoard/HamadaCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- </strong><span class="Style45"><strong>Horrigue, Najet </strong></span><strong>, ISA-ChM -University of Sousse, (<em>Plant Nematology</em>) </strong><a href="SiteWeb/EditorialBoard/HorrigCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Mekki, Mounir</span>, ISAChM-University of Sousse, (<em>Weed Science</em>) </strong><a href="SiteWeb/EditorialBoard/MekkiCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Mnari-Hattab, Monia</span>, INRAT-University of Carthage, (<em>Plant Virology</em>) </strong><a href="SiteWeb/EditorialBoard/MoniaCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
  <p class="Style41 retrait6"><strong>- <span class="Style45">Rhouma, Ali</span>, IRESA/IO-University of Sfax, (<em>Plant Bacteriology</em>) </strong><a href="SiteWeb/EditorialBoard/RhoumaCVtjpp.pdf" target="_blank"><strong>CV</strong></a></p>
</div>


<div id="divid2" style="display:none">
<br>
  <p align="center" class="Style1"><u>- Evaluation Reviewers -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style40"><strong><em> Acknowledgement of Reviewers </em></strong></p>
  <p align="center" class="Style4">&nbsp;</p>
  <p  class="Style4 retrait1"><em>Tunisian Journal of Plant Protection </em> (TJPP) gratefully appreciates the volunteer help of reviewers which evaluate, with care and competence, papers proposed for publication in the 2 Issues of the 11 th Volume, 2016. They are listed below in recognition of their contribution. &nbsp;</p>
  <p  class="Style4 retrait2">Al-Jboory Ibrahim, College Agric., Univ. Baghdad, Iraq<br>
  Allagui, Med B&eacute;chir, INRAT, Univ. Carthage, Tunisia<br>
    Ammar, Mohamed, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Belkadhi, Mohamed Sadok, IRAM/CTCPG, Univ. Gabes, Gabes, Tunisia<br>
    Benazoun, Abdessalam, IAVHassenII-CHA, Agadir, Morocco<br>
    Ben-Hammouda, Moncef, ESAK, Univ. Jendouba, Kef, Tunisia<br>
    Ben Hamouda, Mohamed Lahbib, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Ben Jam&acirc;a, Mohamed Lahbib, INRGERF, Univ. Carthage, Tunis, Tunisia<br>
    Ben Slimane, Hamida, ENSA, Algires, Algeria<br>
    Besri, Mohamed, IAVHassenII, Rabat, Morocco<br>
    Bouhachem-Boukhris, Sonia, INRAT, Univ. Carthage, Tunis, Tunisia<br>
    Boulahia-Khedher Synda, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Braham, Mohamed, CRRHABChM, Univ. Sousse, Chott-Mariem, Tunisia<br>
    Chaabane-Boujnah, Han&egrave;ne, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Chehimi, Sonia, INRAT, Univ. Carthage, Tunis, Tunisia<br>
    Chakali Gahdab, ENSA, Algires, Algeria<br>
    Ch&eacute;rif Raouf, ESAMo, Univ. Carthage, Tunis, Tunisia<br>
    Chermiti, Brahim, ISAChM, Univ. Sousse, Chott-Mariem, Tunisia<br>
    Ciscato, Claudia H.P., Instituto Biologico, Sao Paulo, Brazil<br>
    Debbabi, Hajer, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Dellagi, Alia, AgroParisTech , Paris, France<br>
    Dmowska, Ewa, MIZ, Warswa, Poland<br>
    El Kaoua, Mimoun, Univ. Cadi-Ayyad, Marrakech, Morocco<br>
    Farooq, Muhammad, Univ. Agric., Faisalabad, Pakistan<br>
    Ghanem-Boughanmi, N&eacute;ziha, FSB, Univ. Carthage, Bizerte, Tunisia<br>
    Ghrabi Zeineb, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Grissa-Lebdi, Kaouthar, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Hajlaoui, Mohamed Rabeh, INRAT, Univ. Carthage, Tunis, Tunisia<br>
    Hamada Walid, ESAK, Univ. Jendouba, Kef, Tunisia<br>
    Hamza, Sonia, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Haouala Rabia, ISAChM, Univ. Sousse, Chott-Mariem, Tunisia<br>
    Hull&eacute;, Maurice, INRA, Rennes, France<br>
    Jaber, Farouk, FS, Lebanese Univ., Beirut, Lebanon<br>
    Kallel, Sadreddine, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Koudjil, Mohamed, Univ. Chlef, Chlef, Algeria<br>
    Kouki-Khalfallah, Karima, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Kremer, Robert J., Univ. Missouri-Columbia, Missouri, USA<br>
    Krida, Ghazi, INAT, Univ. Carthage, Tunis, Tunisia<br>
    Massart, S&eacute;bastien, ULg, Gembloux, Belgium<br>
    Mazih, Ahmed, IAV HassenII/CHA, Agadir, Morocco<br>
    Mediouni-Ben Jam&acirc;a, Jouda, INRAT, Univ. Carthage, Tunis, Tunisia<br>
    Mekki, Mounir, ISAChM, Univ. Sousse, Chott-Mariem, Tunisia<br>
    Mhamdi Mahmoud, ISAChM, Univ. Sousse, Chott-Mariem, Tunisia<br>
    Mnari-Hattab, Monia, INRAT, Univ. Carthage, Tunis, Tunisia<br>
    Pasqualini, Edison, Univ. Bologna, Bologna, Italy<br>
    Rhouma, Ali, IRESA/IO, Univ. Sfax, Sfax, Tunisia<br>
    Salghi, Rachid, ENSA, Agadir, Morocco<br>
    Schiffers, Bruno, ULg, Gembloux, Belgium<br>
    Simpson, Stephen J., Univ. Sydney, Sydney, Australia<br>
    Souissi, Thouraya, IRESA/ INAT, Univ. Carthage, Tunis, Tunisia<br>
    Taleb, Abdelkader, IAV HassenII, Rabat, Morocco<br>
    Triki, Mohamed Ali, IO , Univ. Sfax, Sfax, Tunisia<br>
    Ziedan, El-Sayed H.E., NRC, Cairo, Egypt </p>
  <p class="Style4 retrait1" align="justify">Special thanks go to (1) Dr. Abdallah Ben Abdallah and Dr. Faleiro, Jose Romeno, both FAO, Saudi Arabia, and (2) Prof. Ben Jam&acirc;a, Mohamed Lahbib, INRGERF, University of Carthage, Tunis, Tunisia, for writing for TJPP the Guest Editorials in respectively Issues No. 1 and No. 2 of the Volume 11 (2016). </p>
  <p class="Style4 retrait1" align="justify"><em>Many thanks also to Mrs. Monia Seddik which prepares and designs with the Editor-in-Chief the new website of TJPP (2016). </em></p>
  <p class="Style4"><br>
     </p>
  </div>

<div id="divid3" style="display:none;"><br>
  <p align="center" class="Style1"><u>- Evaluation Process -</u></p>
  <p class="Style14">&nbsp;</p>
  <p class="Style4 retrait1" align="justify">Papers proposed for publication in <em>Tunisian Journal of Plant Protection </em>are evaluated by highly qualified national and international expert reviewers of the related disciplines. Contributions on all aspects of plant health are considered. Each proposed paper is evaluated by two volunteer reviewers, one national researcher working inside Tunisia and one international researcher working out of Tunisia. The proposition will be accepted or rejected if both reviewers respectively accept or reject it. If the two reviewer points of view are contradictory, the arbitration of a third specialized volunteer reviewer is requested and will decide for acceptance or rejection of the manuscript. </p>
</div>


<div id="divid11" style="display:none;"><br>
  <p align="center" class="Style1"><u>- Objective and Policy -</u></p>
  <p class="Style14">&nbsp;</p>
  <p class="Style4 retrait1" align="justify"> Online open access to full texts of <i>Tunisian Journal of Plant Protection </i>(TJPP) is with no subscription fees. The objective of publishing TJPP in open access is to freely disseminate research results for plant health specialized scientists in order to globally exchange and generalize knowledge in this field.  </p>
  
    <p class="Style4 retrait1" align="justify"> All TJPP publications are available as <i>Attribution/Non-Commercial </i>works under the <i>Creative Commons License</i> (CC BY-NC) which means that TJPP contents may be freely copied and distributed only for non-commercial purposes providing that credit is given to the publisher and the authors.  </p>
    
     <p align="center"> <img src="SiteWeb/objective.jpg">
    </p>
    </div>


<div id="divid4" style="display:none;"><br>
  <p align="center" class="Style1"><u>- Paper Submission -</u></p>
  <p class="Style14">&nbsp;</p>
  <p class="Style4 retrait1" align="justify"> The original manuscript should be submitted to the Editor-in-Chief of the <i>Tunisian Journal of Plant Protection</i> (TJPP) using the email address <a href="mailto:tjpp@iresa.tn">tjpp@iresa.tn</a>. All the interchanged email messages between the corresponding author and the Editor-in-Chief must be also addressed to the co-authors of the manuscript in Cc. Submitted manuscript must not be published or submitted for publication elsewhere. There are no charges for submission, processing and publication in TJPP.  </p>
</div>


<div id="divid5" style="display:none"><br>
  <p align="center" class="Style14"><img src="SiteWeb/homeing1.png" width="683" height="201"><img src="SiteWeb/homeing2.png" width="680" height="722"> <a href="http://www.cabi.org/publishing-products/online-information-resources/cab-abstracts/?newtitlesonly=0&letter=T#SerialsCited" target="_blank"><img src="SiteWeb/homeing3.png" width="268" height="67" border="0"></a></p>
</div>



<div id="divid6"  style="display:none;">
<br>
<p align="center" class="Style1">&nbsp;</p>
<p align="center" class="Style1"><u>- Current Issue -<br>
</u></p>
<h1 align="center">Tunisian Journal of Plant Protection </h1>
<p align="center" class="Style47">Volume 11, Number 2, December 2016 </p>
<p align="center"><br>
  <span class="Style46"><strong>Contents </strong></span></p>
<p><strong>&nbsp;</strong></p>
<p class="Style4 retrait4"><strong>ALLELOPATHY<br>
</strong><strong>
179- </strong><a href="SiteWeb/CurrentIssue/1Oueslati.pdf" target="_blank"><strong>Differential autotoxicity of five cropped barley varieties. </strong><i>Oueslati, O. and Ben-Hammouda, M.</i> <strong>(Tunisia)</strong></a><strong><br>  
    <br>
    MYCOLOGY<br>
</strong><strong>191- </strong><a href="SiteWeb/CurrentIssue/2BenSalem.pdf" target="_blank"><strong>Evaluation of local watermelon and melon rootstocks resistance to six soilborne plant pathogenic fungi in Tunisia. </strong><i>Boughalleb-M'Hamdi, N., Ben Salem, I., Bnejdi, F., and M'Hamdi, M.</i> <strong>(Tunisia) <br>
    </strong></a><strong>  <br>
    ENTOMOLOGY<br>
    </strong><strong>207- </strong><a href="SiteWeb/CurrentIssue/3Chermiti.pdf" target="_blank"><strong>Life history parameters of Diachasmimorpha longicaudata  on Ceratitis capitata  under laboratory conditions: Implications for mass rearing and biological control. </strong><i>Harbi, A., Abbes, K., Chermiti, B., Martins, D., Hafsi, A., Sabater-Mu&ntilde;oz, B., and Beitia, F. </i><strong> (Tunisia, Spain, Brazil, France, Ireland) </strong></a><br>
    <br>
    <strong> WEED SC.<br>
    </strong><strong>219- </strong><a href="SiteWeb/CurrentIssue/4Sayari2.pdf" target="_blank"><strong>Mapping and monitoring an invasive alien plant in Tunisia: Silverleaf nightshade ( Solanum elaeagnifolium) a noxious weed of agricultural areas. </strong><i>Sayari, N., Brundu, G., and Mekki, M. </i><strong>(Tunisia, Italy)<br>
    <br>
    </strong></a><strong>229- </strong><a href="SiteWeb/CurrentIssue/5Sayari1.pdf" target="_blank"><strong>Inventory of the spontaneous alien flora in Tunisia. </strong><i>Sayari, N. and Mekki, M.</i> <strong>(Tunisia) </strong></a> <br>
    <br>
    <strong>  SHORT COMMUNICATION<br>
    </strong><strong>239- </strong><a href="SiteWeb/CurrentIssue/6Tissaoui.pdf" target="_blank"><strong>Preliminary essay on the aggressiveness of Pyrenophora tritici-repentis  towards five Tunisian varieties of durum wheat ( Triticum durum ). </strong><i>Tissaoui, S., Kamel, S., Mougou-Hamdane, A., Ch&eacute;rif, M., and Nasraoui, B.</i> <strong>(Tunisia)<br>
    <br>
    </strong></a><strong>  FIRST REPORTS<br>
    </strong><strong>245- </strong><a href="SiteWeb/CurrentIssue/7Bouhachem.pdf" target="_blank"><strong>First report on natural enemies of Lixus pulverulentus  on faba bean crops in Tunisia. </strong><i>Boukhris-Bouhachem, S., Hmem-Bourissa, M., and Souissi R.</i><strong>(Tunisia)<br>
    <br>
    </strong></a><strong>251- </strong><a href="SiteWeb/CurrentIssue/8Zine.pdf" target="_blank"><strong>First report of Casama innotata in Jebel Brourmet forest, Tataouine, Tunisia. </strong><i>Ezzine, O., Dhahri, S., Mahdhi, S., Hausmann, A., and Ben Jam&acirc;a M.L.</i> <strong>(Tunisia, Germany)</strong></a><strong>&nbsp; </strong></p>
<p align="center" class="Style4"><strong><br>
  Photo of the cover page: </strong><a href="SiteWeb/CurrentIssue/10PhotoTJPP22.pdf" target="_blank"><strong>Larva of  <i>Casama innotata</i></strong></a> (Courtesy Olfa Ezzine )<br>
    <br>
    <a href="SiteWeb/CurrentIssue/TJPP22.pdf" target="_blank"><strong>[PDF : TJPP Current Issue]</strong></a></p>
</div>


<div id="divid7"   style="display:none;">
<br>
<p align="center" class="Style1"><u>- Current Editorial -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style04"><a name="_GoBack"></a><strong><em>Guest Editorial </em></strong></p>
  <p align="center" class="Style4"><strong><em>Reflection on forest insect pests in the Mediterranean region, with particular attention to Tunisia<br>
  </em>&nbsp; </strong></p>
  <p align="justify" class="Style4 retrait1"><em>The forest area in Mediterranean countries was over 85 million ha, representing 2% of the world's forest area. The Mediterranean vegetation support 20% of the plant species on Earth, where t here are more than 25 000 plant species and more than half are endemic. M any hot spots are located there, giving the Mediterranean ecosystems a high biological value. The climate is typically warmed temperate, with a summer dry season usually not exceeding 4 months but giving it a certain severity. Everywhere however, climate change allows worrying about dramatic problems regarding tree health, as well as risk of extension of Mediterranean pests outside of their native areas. </em></p>
  <p align="justify" class="Style4 retrait1"><em>The Mediterranean vegetation is dominated by evergreen shrubs and sclerophyllous trees adapted to the distinctive climatic regime of summer drought and cool moist winters with only sporadic frost. In addition to the woodland, we distinguish two main types of degraded forest, the maquis (dense shrub formations) and garrigue (more open and aromatic shrubs). The most forest species are: </em>Quercus suber <em> (cork oak), </em>Quercus ilex <em> (holm oak), </em>Cedrus atlantica <em> (Atlas cedar), </em>Pinus halepensis <em> (Aleppo pine), </em>Pinus pinea <em> (stone pine), </em>Pinus pinaster <em> (Maritime pine). </em></p>
  <p align="justify" class="Style4 retrait1"><em>The Mediterranean forest is threatened by abiotic factors (such as air pollution, storms, drought and fire) and other biotic factors (such as woody invasive species, wildlife browsing and grazing). They also have many forest health problems, including those associated with insect pests and diseases. </em></p>
  <p align="justify" class="Style4 retrait1"><em>A total of 89 insect's pests with major outbreaks were reported from the Mediterranean countries (FAO, 2013). Over the 27 insect pests reported as the most one, 13 were coleopterans (beetles), 9 were lepidopterans (butterflies and moths), 4 were hymenopterans (sawflies), and one was a hemipteran (aphid). </em></p>
  <p align="justify" class="Style4 retrait1"><em>Insect pests indigenous to the Mediterranean region cause considerable damage. Bark beetles count among the most dangerous insects that attack pine forests to which they can cause severe damage, such as </em>Tomicus destruens <em> and </em>Orthotomicus erosus <em> which is a carrier of pathogenic fungi and is known to carry </em>Sphaeropsis sapinea <em>, which causes mortality in many </em>Pinus <em> species. Defoliators such as the gypsy moth ( </em>Lymantria dispar <em>) and Pine Processionary Moth �PPM' ( </em>Thaumetopoea pityocampa <em>) are also a regional problem. </em>L. dispar <em> is a significant pest because the caterpillars have various appetites for more than 300 species of trees and shrubs. The caterpillars defoliate trees, leaving trees vulnerable to diseases and can eventually kill the tree. &nbsp;In Tunisia, currently, this pest is in a latency phase (low level and absence of defoliation). However, s ince 1995 the PPM's range has been expanding constantly, in both latitude and altitude. Moreover, in some areas, outbreaks are becoming more severe, as well as repeating over time. The PPM is a major pest in the Mediterranean basin due to their larvae, which voraciously feed on pine needles and have urticating hairs. T he Intergovernmental Panel on Climate Change �IPCC' retained the moth as one of the two insect indicators of climate change because of its expansion with warming up. </em></p>
  <p align="justify" class="Style4 retrait1"><em>Similar invasive forest insects have been introduced in the various Mediterranean countries, originating from other Mediterranean ecosystems and damaging similar tree species. A number of high profile insect pest species native to Australia are established in many Mediterranean countries, where they are causing considerable damage to forests. In Tunisia, six species were reported on </em>Eucalyptus <em> species: </em>Phoracantha semipunctata <em>, </em>P. recurva <em>, </em>Leptocybe invasa <em>, </em>Ophelimus maskelli <em>, </em>Glycaspis brimblecombei <em> and </em>Blastopsylla eucalypti <em>. The outbreaks of many species are now controlled by their natural enemies. </em></p>
  <p align="justify" class="Style4 retrait1"><em>In general, all exotic forest tree species will be attacked by insect pests. Such as </em>Eucalyptus <em>, they were introduced in Tunisia since the fifteen, but 10 years later its xylophagous </em>Phoracantha sempinuctata <em> was detected destroying many hectares of planted areas. </em>P. semipunctata <em> was established in all </em>Eucalyptus <em> forest and survived and multiplied due to the absence of natural enemies. However, 20 years later its egg parasitoid </em>Avetianella longoi <em> was observed where the parasitism rate varies between 30 to 95% in some cases. During the 2000's other wasps gall species were detected. The </em>Eucalyptus <em> gall wasp </em>O. maskelli <em> was detected in 2006. Its arrival was followed after about two years by its parasitoid, </em>Closterocerus chamaeleon <em>. A consistent reduction was found in the observed host range of the gall wasp after the establishment of the parasitoid with a reduction of 83% on </em>Eucalyptus <em> species. Host range narrowed down from 18 to 3 closely-related host species ( </em>E. camaldulensis <em>, </em>E. tereticornis <em> and </em>E. rudis <em>). However, </em>G. brimblecombei <em> was recorded in 2010 and its parasitoid </em>Psyllaephagus bliteus <em> was observed two years later. Its parasitism rate is continuously increasing from 3.7% in August 2012 to 76.4% in August 2016. At this case, forest health monitoring is important, because the control agents will re-establish equilibrium to keep the pest under control, and we do not need to apply control. </em></p>
  <p class="Style4  retrait1"><strong>&nbsp; </strong></p>
  <p align="right" class="Style4 retrait1"><strong><em>Prof. Mohamed Lahbib Ben Jam&acirc;a<br>
Chief of the Lab �Management and Valorisation of the Forest Resources' <br>
  INRGREF, University of Carthage, Tunis <br>
  Tunisia </em></strong></p>
</div>
<div id="divid8"><br>
<p align="center" class="Style1"><u>- Events -</u></p>
  <p class="Style14">&nbsp;</p>
  
  





  <p align="center" class="Style05"><strong><em>Announcement </em></strong></p>
  <p align="center" class="Style4"><strong><em>of </em></strong></p>
  <p align="center" class="Style04"><strong>The 3rd Africa-International Allelopathy Congress AIAC-2018 
 </strong></p>
  <p align="center"><strong><em>Blida, Algeria, 20-22 November, 2018
          <br>
  </em></strong></p>
  <p align="center"><strong>Organized by: <br>
  </strong><strong><em>Laboratory of Research on Aromatic and Medicinal Plants,<br>
  </em></strong><strong><em>Nature and Life Sciences Faculty, <br>
  </em></strong><strong><em>University of Saad Dahlab, Blida 1, Algeria </em></strong></p>
  <p align="center" class="Style4"><strong><em><strong><em><img src="SiteWeb/eventsTJPP13si.png" ></em></strong>&nbsp; <br>
  _________________________________________</em></strong></p>
  <p class="Style4 retrait1" align="justify">&nbsp;</p>
  
  <p align="justify" class="retrait1 Style4"><strong>Preamble
      </strong></p>
  <p class="Style4 retrait1" align="justify">  Allelopathy is a solution for the development of agriculture, forestry and the environment. It aims to improve the productivity of field crops, vegetables and fruit trees, as well as their conservation. The allelochemicals, natural products and phytochemicals scientists work together to reduce pollution and maintain ecological balance. Those products are currently widely used in production and crop protection, as well as in agroforestry and horticulture. In this concept, allelopathy is for sustainable agriculture. </p>
  <br><br>

  <p align="justify" class="retrait1 Style4"><strong>Invitation
  </strong></p>
  <p class="Style4 retrait1" align="justify"> The Laboratory of Research on Aromatic and Medicinal Plants with the collaboration of  Nature and Life Sciences Faculty of Blida 1 University, have the great pleasure to invite scientists to participate to the 3rd Africa-International Allelopathy Congress (AIAC-2018) which will be organized for the first time in Algeria, at Blida 1 University, from 20 to 22 November, 2018. This congress is organized every two years and constitutes an important meeting place for researchers, industrial exhibitors and PhD students in all fields of allelopathy in African countries and worldwide. This congress is organized with collaboration of Allelopathy
  Journal and Tunisian Journal of Plant Protection (TJPP). The communications presented in this lecture will be peer reviewed and those judged appropriate will be published in the Special Issues of Allelopathy Journal and TJPP.</p>
<br><br>
  <p align="justify" class="retrait1 Style4"><strong>Objectives  </strong></p>
  <p align="justify" class="Style4 retrait1">This congress aims to bring together active researchers, PhD students and industrialists working in the field of allelopathy in Africa and internationally, highlighting the current state of research for innovation and the development of  the socio-economic sector, to review progress, identify constraints and project future prospects for basic and applied research in Allelopathy.</p>
  <p align="justify" class="Style4 retrait1">This congress will be held in English and French, according to the following themes:    </p>
  <p align="justify" class="Style4 retrait1">Theme 1: Allelopathy in Sustainable and Organic Agriculture,</p>
  <p align="justify" class="Style4 retrait1">Theme 2: Allelopathy in Natural Ecosystems & Invasive Plants,        </p>
  <p align="justify" class="Style4 retrait1">Theme 3: Allelopathy in Soil Sickness,          </p>
  <p align="justify" class="Style4 retrait1">Theme 4: Chemistry of Allelochemicals,            </p>
  <p align="justify" class="Style4 retrait1">Theme 5: Physiology, Biochemistry  and Molecular Biology of Allelopathy,              </p>
  <p align="justify" class="Style4 retrait1">Theme 6: Allelopathy Mechanisms and Interactions.</p>
 <br><br>
  <p align="justify" class="retrait1 Style4"><strong>Honorary Presidents of the Congress</strong></p>
  <p class="Style4 retrait1" align="justify">
-Pr Mohamed Tahar Abadlia (President of the University of Saad Dahlab-Blida 1),</p>
  <p class="Style4 retrait1" align="justify">-Pr Atika Benrima (Dean of the Nature and Life Sciences Faculty). </p>
 <br><br>
  <p align="justify" class="retrait1 Style4"><strong>President of the Congress  </strong>
  <p class="Style4 retrait1" align="justify">- Dr Saida Messgo-Moumene (Laboratory on Research of Aromatic and Medicinal Plants).
<br><br>
   <p align="justify" class="retrait1 Style4"><strong>Scientific Committee
     </strong>
    <p class="Style4 retrait1" align="justify"><strong>President</strong>: Dr Messgo-Moumene, Saida (LRPMA, Blida 1 University, Algeria) 
    <p class="Style4 retrait1" align="justify"><strong>Members</strong>:          
    <p class="Style4 retrait1" align="justify">-	Dr Abdellaoui, Khemais (ISAChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Dr Aissat, Abd El Kader (LRPMA, Blida 1University, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Allal-Benfekih, Leila (LRPMA, Blida1 University, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Alsadawi, Ibrahim (University, Iraq)
        <p class="Style4 retrait1" align="justify">-	Pr Assaf, Nabil (FAO, Algeria) 
        <p class="Style4 retrait1" align="justify">-	Dr Bencherchali, Mohamed (LRPMA, Blida 1 University, Algeria)
        <p class="Style4 retrait1" align="justify">-	Dr Bendifellah, Leila (M�Hamed Bouguera University, Boumerdes, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Ben Hadda, Taibi (Mohamed 1 University, Oujda, Morocco)
        <p class="Style4 retrait1" align="justify">-	Pr Boureghda, Houda (ENSA, El Harrach, Algeria) 
        <p class="Style4 retrait1" align="justify">-	Dr Chaieb,Ikbal (CRRHABChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Dr Chaouia, Cherifa (Blida 1 University, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Cheema, Zahid Ata (University of Agriculture, Faisalabad, Pakistan) 
        <p class="Style4 retrait1" align="justify">-	Pr Chemat, Farid (University of Avignon, France)
        <p class="Style4 retrait1" align="justify">-	Dr Chemat, Smain (CRAPC, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Daami-Remadi, Mejda (CRRHABChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Pr Della Greca, Marina (Universit� DegliStudi, Napoli, Italy)
        <p class="Style4 retrait1" align="justify">-	Dr Dridi-Al Mohandes, Bouthaina (ISA-CM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Pr El-Shora, Hamed (Mansoura University, Egypt)
        <p class="Style4 retrait1" align="justify">-	Pr Fernandez, Catherine (Aix-MarseilleUniversity, France) 
        <p class="Style4 retrait1" align="justify">-	Pr Haouala,Rabiaa (ISAChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	PrIlker �zyigit, Ibrahim (Marmara University, Turkey) 
        <p class="Style4 retrait1" align="justify">-	Pr Ismaili-Alaoui, Mustapha (IAV Moahmed 5, Rabat, Morocco)
        <p class="Style4 retrait1" align="justify">-	Dr. Jabnoun-Khiareddine,  Hayfa (CRRHABChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Pr Kato-Noguchi, Hisashi (Kagawa University, Japan)
        <p class="Style4 retrait1" align="justify">-	Dr.  Khanfir-Ben Jenana, Raoudha (ISAChM/ATAD, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Dr Korteby-Mefti, Hakima (LRPMA, Blida 1 University, Algeria).
        <p class="Style4 retrait1" align="justify">-	Pr Krimi, Zoulikha (Blida 1University, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Medjdoub-Bensaad, Feroudja (Mouloud Mammeri University, Tizi-Ouzou, Algeria)
        <p class="Style4 retrait1" align="justify">-	Pr Narwal, Shamsher (Chief Editor of Allelopathy Journal, India) 
        <p class="Style4 retrait1" align="justify">-	Pr Nasraoui, Bouzid (INRAT, Chief Editor of TJPP, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Pr Olubmni, Fadina (Ilorin University, Nigeria)
        <p class="Style4 retrait1" align="justify">-	Pr S�nchez-Moreiras, Adela M. (University of  Vigo, Editor of Journal of Allelochemical Interaction, Spain)
        <p class="Style4 retrait1" align="justify">-	Pr Molinillo, Jos� M. G. (Universidad de C�diz, Spain)
        <p class="Style4 retrait1" align="justify">-	Pr Shi-ming,Luo (South China Agricultural University, China)
        <p class="Style4 retrait1" align="justify">-  Pr Tounsi, Slim (CBS, Tunisia)
        <p class="Style4 retrait1" align="justify">-	Dr Zendouche, Wahid (INRF, Algeria)
        <p class="Style4 retrait1" align="justify">        
       <br><br>
       
        <p align="justify" class="Style48"><strong>Organizing Committee          </strong>
        <p class="Style4 retrait1" align="justify"><strong>President</strong>: Dr Belguendouz, Rachida  (LRPMA, Blida 1 University)
  </em>        
        <p class="Style4 retrait1" align="justify"><strong>Members</strong>            
        <p class="Style4 retrait1" align="justify">-	Dr Abbad, Mohamed (Blida1 University)
        <p class="Style4 retrait1" align="justify">-        Dr Ammad, Faiza (Blida 1 University) 
        <p class="Style4 retrait1" align="justify">-	Mrs Ayachi, Nabila (LRPMA, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Ms Ben Amor, Safia (LRPMA, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	MrBouchekkif, Smain (Biotechnologies Department, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Dr Boutahraoui, Ahmed  (Biotechnologies Department, Blida 1University )
        <p class="Style4 retrait1" align="justify">-	Mr Bouteldja, Abderahmane  (Rectorate, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Ms Chebata, Nada (LRPMA, Blida1 University)
        <p class="Style4 retrait1" align="justify">-	Mr Degaichia, Houssem (Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Dr Djenass, Katia (Blida 1 University) 
        <p class="Style4 retrait1" align="justify">-	Mr Djidji, Hakim (Biotechnologies Department, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	MrsFa�di, Houria (LRPMA, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Mrs El Elezz�ar, Fatiha (LRPMA, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Ms Ghanai, Rafika (LRPMA, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Mr Guenachi, Belkacem (LRPMA, Blida1 University)
        <p class="Style4 retrait1" align="justify">-	Ms Hamel, Amira (LRPMA, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Ms Hchachna, Hind (LRPMA, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Mrs Baba-A�ssa, Karima (Blida1 University)
        <p class="Style4 retrait1" align="justify">-	Dr Nebih, Daouia (Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Ms Oualha, Lillia (LRPMA, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Dr Outtar, Fahima (LRPMA, Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Dr Ramdane, Sid Ali (Blida 1 University)
        <p class="Style4 retrait1" align="justify">-	Mr Saboundji, Samir (Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Dr Sabri, Karima (Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Ms Tadjine, Nac�ra (LRPMA, Blida 1University)
        <p class="Style4 retrait1" align="justify">-	Dr Zouaoui, Ahmed (Biotechnologies Department,  Blida 1 University)
        <p class="Style4 retrait1" align="justify">&nbsp;</p>
   <p><p align="right" class="Style4 retrait1">&nbsp;</p>

<!-- d�but deuxi�me vents -->


<p>&nbsp;</p>

 <p align="center" class="Style4"><strong><em><br>
   <br>
   </em></strong></p>
</div>
<div id="divid10" style="display:none"><br>
<p align="center" class="Style1"><u>- Previous Issues -</u></p>

<p  ><h3 align="center"style="font-family:Arial;color:#03F;"> Tunisian Journal of Plant Protection (TJPP) </h3>

</p>
 
  <br>
<p class="retrait2 Style4 Style10">
<strong>21) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-11-1.pdf" target="_blank">Vol. 11, No. 1, June 2016 </a><br><br></strong>
<strong>20) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-10-2.pdf" target="_blank">Vol. 10, No. 2, December 2015 </a><br><br></strong>
<strong>19) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-10-1.pdf" target="_blank">Vol. 10, No. 1, June 2015  </a><br><br></strong>
<strong>18) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-9-2.pdf" target="_blank">Vol. 9, No. 2, December 2014  </a><br><br></strong>
<strong>17) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-9-1.pdf" target="_blank">Vol. 9, No. 1, June 2014  </a><br><br></strong>
<strong>16) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-8-2.pdf" target="_blank">Vol. 8, No. 2, December 2013 </a><br><br></strong>
<strong>15) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-8-1.pdf" target="_blank">Vol. 8, No. 1, June 2013  </a><br><br></strong>
<strong>14) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-7-2.pdf" target="_blank">Vol. 7, No. 2, December 2012  </a><br><br></strong>
<strong>13) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-7-1.pdf" target="_blank">Vol. 7, No. 1, June 2012  </a><br><br></strong>
<strong>12) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-6-2.pdf" target="_blank">Vol. 6, No. 2, December 2011  </a><br><br></strong>
<strong>11) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-6-1.pdf" target="_blank">Vol. 6, No. 1, June 2011 </a><br><br></strong>
<strong>10) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-5-2.pdf" target="_blank">Vol. 5, No. 2, December 2010  </a><br><br></strong>
<strong>9) TJPP,  <a href="SiteWeb/PreviousIssues/TJPP-5-1.pdf" target="_blank">Vol. 5, No. 1, June 2010  </a><br><br></strong>
<strong>8) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-4-2.pdf" target="_blank">Vol. 4, No. 2, December 2009  </a><br><br></strong>
<strong>7) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-4-1.pdf" target="_blank">Vol. 4, No. 1, June 2009 </a><br><br></strong>
<strong>6) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-3-2.pdf" target="_blank">Vol. 3, No. 2, December 2008 </a><br><br></strong>
<strong>5) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-3-1.pdf" target="_blank">Vol. 3, No. 1, June 2008</a><br><br></strong>
<strong>4) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-2-2.pdf" target="_blank">Vol. 2, No. 2, December 2007 </a> <br><br></strong>
<strong>3) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-2-1.pdf" target="_blank">Vol. 2, No. 1, June 2007 </a> <br><br></strong>
<strong>2) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-1-2.pdf" target="_blank">Vol. 1, No. 2, December 2006 </a><br><br></strong>
<strong>1) TJPP, <a href="SiteWeb/PreviousIssues/TJPP-1-1.pdf" target="_blank">Vol. 1, No. 1, June 2006 </a></strong></p></div>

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
