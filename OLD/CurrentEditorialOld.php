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
.Style48 {
	font-family: Tahoma;
	font-size:20px;}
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
    <a href="/SiteWeb/TJPPsi2018/CurrentIssue/TJPPsi2018.pdf" target="_blank"><img src="/SiteWeb/TJPPsi2018/CurrentIssue/coverPagesi2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>
	<span class="Style16">- Last Issue - </span> <br>
    <a href="SiteWeb/CurrentIssue/TJPP12-2.pdf" target="_blank"><img src="SiteWeb/coverPageDec2017.jpg" width="100" height="141" border="0"></a>	<br>	
    <br>
	
	<br>
	<br>	
	<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0">	<br>
	<br>
	<br>
    <span class="Style12"> Last update : April 2018            </span>
	

	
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


<div id="divid7">
<br>
<p align="center" class="Style1"><u>- Current Editorial -</u></p>
  <p class="Style14">&nbsp;</p>
  
  



  
  <p align="center" class="Style48"><a name="_GoBack"></a><strong><em>Guest Editorial </em></strong></p>
  <p align="center" class="Style48"><strong><em>Agriculture and Sustainable Development: 
        <br>
        Control of Pests with Selective Products
 </em>&nbsp;</strong></p>
  <p align="center" class="Style4">&nbsp;</p>
  <p align="justify" class="Style4 retrait1"><em>
 </em></p>
 
  <p><p align="justify" class="Style4 retrait1"><em>The losses caused by various pests to crops generally vary from 30-50% depending on the region and the crop. In order to satisfy the alimentary needs of an ever increasing population, it is imperative to reduce these losses caused by various pests to crops and stored products. Several methods were used for controlling pests, in which the </em><em> conventional insecticides such as organophosphorous, carbamates and pyrethroids </em><em>play an important role. </em><em></em><em>Improving pest control means is a global challenge to preserve human and animal health, secure food reserves and reduce losses while respecting the environment and the rules of sustainable development. It is therefore essential to develop new products and / or new approaches that combine different ways of pest and vector control. </em></p>
  <p><p align="justify" class="Style4 retrait1"><em>The negative effects of </em><em>conventional neurotoxins </em><em> on the environment has resulted in the implementation of integrated pest management approaches applying environmentally-friendly and sustainable methods to control major insect pests of crops and veterinary and human importance. Among these approaches the development of novel insecticides with selective properties acting on biochemical sites or on physiological processes. Based on the advances in insect physiology selective agents such as the insect growth disruptors (IGDs) have been developed. These IGDs affect the hormonal regulation of molting and developmental processes. Since their discovery, these new insecticides have been the subject of several detailed reviews. The following classes of IGDs have been successively developed; the juvenile hormone analogs, the inhibitors of chitin biosynthesis and the molting hormone agonists. </em></p>
  <p><p align="justify" class="Style4 retrait1"><em>Larval growth and development in insects are regulated by the polyhydroxylated steroid 20-hydroxyecdysone and the sesquiterpenoid juvenile hormone (JH). In the adult stage, these hormones are also involved in the regulation of reproductive maturation. In 1967, C. Williams suggested that compounds that mimic the concept of JH action can be used as third generation insecticides with an eco-toxicological benign profile, and since then, numerous JH analogs (JHAs) have been discovered. Such compounds are toxic during the embryonic, last larval, and reproductive stages of insects, and some have been commercialized as a new class of insect growth regulators (IGRs). Most of the early analogs are based on the terpenoid structure of JH. The most active ones are methoprene and hydropene. More recently, several highly active compounds, such as fenoxycarb, pyriproxyfen and kinoprene have been synthesized. These products have not the expected success, because of their rapid photo-degradation (methoprene) and high toxicity to aquatic organisms (pyriproxyfen). </em></p>
  <p><p align="justify" class="Style4 retrait1"><em>The insect cuticle is secreted by the epidermal cells and consists mainly of chitin and protein. Chitin is a polysaccharide (N-acetyl-D-glucosamine polymer). It is present in fungi, diatoms and certain groups of invertebrates such as arthropods and nematodes. The fact that chitin has only a limited distribution among certain organisms makes it an attractive target for the development of specific active agents. </em><em>The benzophenylureas (BPUs) prevent typically the molting process. They </em><em>were found to disturb the cuticle secretion (thickness and fine structure) and to inhibit the incorporation of radio-labeled precursors into chitin confirming their primary mode of action on chitin biosynthesis. </em><em>In addition, these chemical agents affect reproduction in several insect orders, primarily by causing a reduction in egg hatch. Diflubenzuron (Dimilin 25WP) is the most investigated BPU derivative widely used in the control of insect pest in agriculture and forestry. Since its introduction, a number of other BPU derivatives have been developed such as flucycloxuron, triflumuron, hexaflumuron or novaluron. </em></p>
  <p><p align="justify" class="Style4 retrait1"><em>Besides these IGDs, </em><em>the non-steroidal ecdysteroid agonists, </em><em>also called moulting-accelerating compounds (MACs), have been discovered. They </em><em>mimic the action of the steroid insect moulting hormone, 20-hydroxyecdysone (20E), and manifest their activity by binding to the ecdysteroid receptor complex in a manner competitive with ecdysteroids, inducing a precocious and incomplete lethal moult </em><em>in several insect orders </em><em>. Four products have been commercialized. Halofenozide was found to be more toxic to coleopteran pests while methoxyfenozide was more potent against lepidopteran species. The ecdysteroid agonists affect reproduction in different insect orders, mainly by reducing fecundity and egg viability, or sexual behavior. </em></p>
  <p><p align="justify" class="Style4 retrait1"><em>Conclusively, the use of pesticides is expected to shrink more and more in coming years due to environmental imperatives. Integrated pest management is necessary with a reasoned chemical control based on the appreciation of a threshold of harmfulness or economic tolerance and using selective insecticides such as the IGDs. These new selective insecticides have potential for use in integrated pest management </em><em> regarding their specific mode of action on insects and </em><em>their low eco-toxicological risks. They constitute a good alternative to conventional insecticides. For environmental risk assessment, the </em><em>potential side-effects of </em><em>these alternative chemical agents on ecosystems particularly on non-target organism like the auxiliary agents, must be investigated. The valorization of plant extracts is a promising alternative. However, the further research must focus on their mode of action and their potential hazards on ecosystems. </em></p>
  <p>&nbsp;</p>
  <p class="Style4  retrait1"><strong>&nbsp; </strong></p>
  <p align="right" class="Style4 retrait1"><strong><em>
Prof. Noureddine Soltani<br>
Laboratory of Applied Animal Biology, Faculty of Sciences<br>
University of Badji Mokhtar, Annaba, Algeria<br>
</em></strong></p>
</div>

<div id="divid8"  style="display:none"><br>
<p align="center" class="Style1"><u>- Recent News -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style05"><strong><em>Plant Protection News </em></strong></p>
  <p align="center" class="Style4"><strong><em>Report </em></strong></p>
  <p align="center" class="Style4"><strong><em>on</em></strong></p>
  <p align="center" class="Style4"><strong>LAUNCHING WORKSHOP </strong></p>
  <p align="center" class="Style4"><strong>Adaptive Management and Monitoring of the Maghreb's Oasis Systems Project (GCP/SNE/002/GFF)</strong></p>
  <p align="center" class="Style4"><strong><em>Tozeur, Tunisia, 19-21 September, 2016 <br>
  </em></strong></p>
  <p align="center" class="Style4"><strong><em><img src="SiteWeb/currentNews.png" width="483" height="306">&nbsp; <br>
  </em></strong></p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp;FAO project ID: 629461, GEF/LDCF/SCCF Project ID: 5798 </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Resource Partner: Global Environment Facility (GEF) </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Recipient Countries: Mauritania, Morocco and Tunisia </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Financing Plan: GEF/LDCF/SCCF, Allocation: GEFTF (USD 1,726,484) </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; The Global Environmental Objective of the project is: To enhance, expand and sustain the adaptive management and monitoring of the Maghreb oasis systems </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; This project is coordinated by regional coordinator Mr. Slaheddine Abdedaiem and national coordinator Mr. Ahmed Namsi (CRRAO-Degache)<br>
  </em></p>
  <p class="Style4 retrait5" align="justify">This project is based on the key assumption that adequate and timely knowledge is key to the sustainable management of oases. The project recognizes that, to date, a key barrier to the sound management of oases has been the lack of understanding, among the key oasis users, of trends, indicators, and dynamics of the oasian ecosystem. It is therefore focusing on providing the right kind of knowledge, to the right kind of users, at the appropriate time. The project will be supporting activities addressing the barriers that prevent dynamic conservation and adaptive management of Maghreb oasis ecosystems. To do so, the project will endeavor to: </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Enhanced institutional sk <a name="_GoBack"></a>ills and technical capacity for managing, monitoring and analyzing the oasis production systems (outcome 1). <em>Among others, Phytosanitary systems and especially the p est and disease surveillance </em></p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Local Stakeholders' capacities are enhanced to disseminate knowledge and conduct trainings on best practices for SLM and better management of oases (outcome 2). <em>In between, best practices in methods of control against pests and diseases. </em></p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; Increased awareness among policy makers, communities, associations and networks about oasis ecosystems and adaptive management tools (outcome 3). </p>
  <p class="Style4 retrait1" align="justify">&#149;&nbsp; The project's Monitoring and Evaluation System enables adaptive management (outcome 4) <br>
  </p>
  <p class="Style4 retrait5" align="justify">Thus, within the scope of this project, two main levels of activities are considered: (1) to support country level information systems on oasian degradation trends, as well as monitoring systems that will enhance the national and regional monitoring and management of oasis ecosystems, and (2) linking and harmonizing initiatives at a local level while sharing knowledge on best adaptive management practices. </p>
  <p align="right" class="Style4"><strong><em>&nbsp; </em></strong></p>
  <p align="right" class="Style4 retrait1"><strong><em>Dr. Ahmed Namsi<br>  Plant Pathologist Researcher<br>  RRCOA, Tozeur, Tunisia </em></strong>
  </p>
</div>

<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<div id="divid9" style="display:none"><br>
<p align="center" class="Style1"><u>- Recent Doctorates -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center"><span class="Style04"><strong><em>Recent Doctorate Theses in Plant Protection </em></strong><strong>( <em>2015/16 </em>)<br>
  </strong></span></p>
  <p align="center">&nbsp;</p>
  <p>
  <p align="justify" class="Style4 retrait6"><strong>Ehsine, M'hammed.2015. Relationship <em>Phoenix dactylifera </em> L. <em>Oryctes agamemnon </em>Burm. in oases of southern Tunisia. </strong><strong>Doctorate Thesis in Biological Sciences, </strong><strong>Faculty of Sciences of Sfax, University of Sfax, Sfax, Tunisia. 168 pp. </strong><em> (Public Defense: 26 December 2015) </em></p>
  <p align="justify" class="Style4 retrait1">This work was carried out in the date palm area in southern Tunisia. It constitutes a contribution to the knowledge of some bio-ecological parameters of <em>Oryctes agamemnon </em>in order to conceive a control strategy against this pest. </p>
  <p align="justify" class="Style4 retrait1"><em>O. agamemnon </em>was reported for the first time in Tunisia in 1995 in the oases of Tozeur and it is currently present in the oases of Rjim Ma&agrave;toug in the region of Kebili. The infested oases by <em>O. agamemnon </em>in both regions present 9% of the total area of the oases of Tunisia. </p>
  <p class="Style4 retrait1" align="justify">The study of the ecology of this pest showed that it is devastating insect, associated with date palm tree in this region. Furthermore, the manure allows the proliferation and the multiplication of the insect, and constitutes a certain way for its dissemination. </p>
  <p class="Style4 retrait1" align="justify">The most important damages of the pest are caused by larval stages, mainly the larva of the third stage. Damage concerns various organs of the date palm trees and the offshoots leading to the decrease of their resumption rate. </p>
  <p class="Style4 retrait1" align="justify">Field survey showed that <em>O. agamemnon </em>is a univoltine species, with a single flight peak. Adults appear in the field around late May early June and the population continues to build up until maximum numbers are reached between the end July and early August. The monitoring of nocturnal activity showed that it starts its activities roughly 40 min after the sunset and continues until approximately 1 hour before sunrise. We remarked that the sex ratio of the cumulated number of trapped adults in the different years of the survey was in favor of females. </p>
  <p class="Style4 retrait1" align="justify">The study of the biological characteristics of the insect allowed showing that <em>O. agamemnon </em>is an oviparous insect. It can lay fertile eggs only after a mating. The average number of eggs laid by a female is about 28 spread out over an average period of 37 days, with a rate of average fertility of 81% and a rate mean of survival 49%. The total duration of its development cycle is about 249 days among which more than 50% of this duration is dominated by the third stage larva. </p>
  <p class="Style4 retrait1" align="justify">The various measures and observations performed on larval stages show that the width of the cephalic capsule and the length of the mandible can be two reliable criteria for the distinction between the various larval stages of <em>O. agamemnon </em>and that the structure of mandible and particularly the form of the sensory areas of antennas can be used as a key for identification of the species. </p>
  <p class="Style4 retrait1" align="justify">The study of the genetic variability of <em>O. agamemnon </em>in the oases of the South Tunisia shows, that the ISSR is applicable for its molecular characterization and that there is a structuring within the populations which seems to be related with the kind of reproduction of the insect. </p>
  <p class="Style4 retrait1" align="justify">Morphological characterization of native entomopathogenic nematode showed that it belongs to the genus <em>Heterorhabditis </em>, and it can be multiplied in vitro. Its use against the larvae of <em>O. agamemnon </em>opens perspectives for its inclusion as the main component of an integrated pest management program against this pest.</p>
  <p class="Style4 retrait6" align="justify"><strong><br>
    Ben Fekih, Ibtissem. 2016. </strong><strong>Natural occurrence of aphid pathogenic fungi from the phylum <em>Entomophthoromycota </em> and their pathogenicity on <em>Sitobionavenae </em> (Fabricius) and <em>Rhopalosiphumpadi </em>(L.). </strong><strong>Doctorate Thesis in Agronomic Sciences (Phytiatry), </strong><strong>INAT, University of Carthage, Tunis, Tunisia, 130 pp. </strong><em>(Public Defense: 06 February 2016) </em></p>
  <p class="Style4 retrait1" align="justify">This thesis considers taxonomic and ecological aspect of aphid-pathogenic fungi. The overall objective was to obtain knowledge about the fungal pathogens of aphids (Hemiptera, Aphididae) in various agricultural systems in Tunisia which are relevant in future for their use as biological control agents. Entomopathogenic fungi parasitizing aphids on different crops and weeds were investigated in Tunisia. Fungal species were identified based on morphological characters such as shape, size, and number of nuclei in the primary conidia. Molecular characterization using P CR on the internal transcribed spacer 1 region (ITS1) was also performed. We documented for the first time in Tunisia four entomopathogenic fungi from the new phylum <em>Entomophthoromycota </em>: <em>Pandora neoaphidis </em>, <em>Entomophthora planchoniana </em> (Entomophthorales: Entomophthoraceae), <em>Conidiobolus obscurus </em> (Entomophthorales: Ancylistaceae) and <em>Neozygites fresenii </em> (Neozygitales: Neozygitaceae), infecting 10 different aphid species . <em>P. neoaphidis </em> and <em>E. planchoniana </em> were recorded on all sampled aphid species and sites, whereas <em>C. obscurus </em> and <em>N. fresenii </em> were sporadically reported. Two methods were used to assess prevalence of <em>P. neoaphidis </em> and <em>E. planchoniana </em> on <em>Sitobion avenae </em> and <em>Rhopalosiphum padi </em> infesting barley and <em>Myzus&nbsp;persicae </em> infesting peach and potato crops. The first method consists on daily records of aphid cadavers occurring after sampling and incubation of l iving aphids till death and mycosis development. The second method consists on infection records of aphid cadavers showing entomophthoralean symptom in the field. Both methods have demonstrated the important role of both fungal species in declining green peach and cereal aphid populations. However, only the method 1 was considered due to challenges related to fungal identification from old cadavers. Prevalence of <em>P. neoaphidis </em> and <em>E. planchoniana </em> seems to be affected by bioclimatic zones and target crops. <em>P. neoaphidis </em> was more prevalent in sub-humid areas on <em>S. avenae </em>and <em>R. padi, </em> to be more common in semi-arid zones on <em>M. persicae </em>. For <em>E. planchoniana, </em>the fungus occurred with no significant differences on barley associated aphids in all target sites, while it was more prevalent in dry environment on <em>M. persicae </em>. Susceptibility of <em>S. avenae </em> and <em>R. padi </em> to fungal infection wastested in vitro through cross transmission experiment. The use of <em>S. avenae </em> cadavers as inoculum sources either for <em>P. neoaphidis </em> or <em>E. planchoniana </em> to infect healthy <em>S. avenae </em> and <em>R. padi </em> individuals has shown possible transmission of both mycoses. Conspecific aphids ‘ <em>S. avenae </em>/ <em> S. avenae' </em> were found to be more susceptible to fungal infection than different aphid species ‘ <em>S. avenae </em>/ <em> R. padi' </em>. Within the adopted model, biological control potentials of <em>P. neoaphidis </em> and <em>E. planchoniana </em> have been proved. </p>
  <p class="Style4 retrait6" align="justify"><strong><br>
    Ben Salem, Ibtissem 2016. Phenotypic and genotypic characterization of <em>Monosporascus </em>species causing Monosporascus root rot and vine decline of cucurbits in Tunisia and IPM approaches. Doctorate Thesis in Agronomic Sciences (Plant Protection and Environment), ISA Chott-Mariem,&nbsp;University of Sousse,&nbsp;Chott-Mariem, Tunisia, 190 pp.&nbsp; </strong><em>(Public Defense: 08 April 2016) </em></p>
  <p class="Style4 retrait1" align="justify">Monosporascus Root Rot and Vine Decline (MRRVD) of cucurbits is a disease that becomes prominent in several cucurbit-producing areas under field and greenhouse conditions worldwide. Prospections carried out in 2009/10 in some cucurbit-growing areas revealed the presence of another species, <em>Monosporascus eutypoides </em>. To confirm this hypothesis, a phenotypic and genomic characterization of isolates of <em>Monosporascus </em> spp. from 12 countries was determined. Themulti-gene analysis (ITS, EF-1a, ß-tub and microsatellites) identified a level of polymorphism that enabled separation of <em>M. cannonballus </em>, <em>M. eutypoides </em> and <em>Monosporascus ibericus </em>. However, a low genetic diversity within Tunisian isolates of <em>M. cannonballus </em> based on the mycelial compatibility groups (MCG) and ITS sequences. Same results were found between Tunisian and other isolates from 11 countries according to the analysis of the MCG and microsatellites groups. A disease management trials under field conditions was conducted during two growing seasons (2009/10 and 2010/11) based on crop sequences of two cucurbits (melon cv. Afamia, watermelon cv. Sentinel, and watermelon cv. Sentinel grafted on <em>Cucurbita maxima </em> &times; <em>C. moschata </em> (cv. TZ-148), and a culture of Solanaceae tomato cv. Giganti). The quantification of ascospores was altered between the two cucurbits and tomato revealing the relationship cucurbits- <em>M. cannonballus </em>. The disease incidence revealed the sensitivity of watermelon and melon in 2010 (69%) and in 2011 (55-46%) compared to the grafted watermelon in 2010 (45%) and 2011 (42%). Some crops have showed a disease severity index ( DSI ) of 2 at the third sampling date (70 DAP) in 2011. The various vegetative growth parameters (stem height (HT), dry weight of the aerial part (PSPA) and root (PSR)) have confirmed this conclusion. </p>
  <p class="Style4 retrait1" align="justify">The efficiency of three fungicides (Alto Super&reg; (propiconazole + cyproconazole) Horizon&reg; (tebuconazole) and Maxim&reg; (fludioxonil)) under fields (2011/12) was evaluated against MRRVD among two cucurbits (melon (cv. Galia), watermelon (cv. Dumara) and watermelon (cv. Dumara) grafted on TZ-148 according to three scenarios by drenching soil. No significant differences were recorded between fungicides for all studied variables except for root development index (RDI). The reduction in the progress of the damage by <em>M. cannonballus </em> was spotted from the first date of treatment ( 09/07/2012 ). Maxim&reg; showed a beneficial effect on root development by improving the index RDI , especially in combination with grafted plants. The field trial results were less promising and require more work. </p>
  <p class="Style4  retrait6" align="justify"><strong><br>Ezzine, Olfa. 2016. Insect/host-plant interaction: <em>Orgyia trigotephras </em>Boisduval, 1829 (Lepidoptera, Eribidae) in Tunisia. </strong><strong>Doctorate </strong><strong>Thesis in Biological Sciences. Faculty of Sciences of Tunis, </strong><strong>University of El-Manar, Tunis, </strong><strong>Tunisia, 137pp. </strong><em>(Public Defense: 12 May 2016) </em><a name="_GoBack"></a>&nbsp; </p>
  <p class="Style4 retrait1" align="justify">In Tunisia, <em>Orgyia trigotephras </em> is bivoltine, with a spring generation and an autumn generation.Two lineages A (in the North-East) and B (in the North-west) of <em>O. trigotephras </em> were identified. Lineage A was observed on <em>Quercus </em><em>coccifera </em>, <em>Pistacia lentiscus </em>and <em>Erica multiflora </em>, nevertheless lineage B was observed on <em>Q. </em><em>suber </em>and <em>Q. </em><em>coccifera </em>. </p>
  <p class="Style4 retrait1" align="justify">In the North-East, larvae of <em>O. trigotephras </em>, polyphagous, were observed on <em>Arbutus unedo </em>, <em>Calicotome villosa </em>, <em>Cistus crispus </em>, <em>E. arborea </em>, <em>E. multiflora </em>, <em>P. lentiscus </em> and <em>Q. coccifera. </em>Pupation and egg laying take place on <em>C. villosa </em>, <em>E. arborea </em>, <em>E. multiflora </em>, <em>Phillyrea media </em>, <em>P. lentiscus </em> and <em>Q. coccifera </em>. L arvae and egg-masses are rarely foun d on <em>Daphne gnidium </em>and <em>Pinus halepensis </em>. </p>
  <p class="Style4 retrait1" align="justify">At lab, larval development of <em>O. trigotephras </em> is better on <em>Q. coccifera </em> than on <em>P. lentiscus </em>, <em>E. multiflora </em>, <em>E. arborea </em>and <em>Ph. Media </em>. Nutritional indexes (TRC, TRI, ECD, ECI and DA) varied between species. Also, field feeding trials showed that female fecundity differs between species. </p>
  <p class="Style4 retrait1" align="justify">Attractiveness test showed that 2 nd , 3 rd , 4 th and 5 th instar larvae of the spring generation choose variably the tested foliage of <em>Q. suber </em>, <em> Q. coccifera </em>, <em>P. lentiscus </em>, <em>Ph. media </em>, <em>D. gnidium </em>, <em>E. multiflora </em>and <em>C. monspelienisis. </em>Olfactometric analysis showed that 3 rd , 4 th and 5 th instars larvae of the autumn generation choose preferentially tested foliage of <em>Q. coccifera </em>, <em>P. lentiscus </em>, <em>E. multiflora </em>, <em>E. arborea </em>, <em>C. crispus </em>, <em>Ph. media </em>, <em>D. gnidium </em>and <em>Myrtus communis </em>. Flavonols levels varied according the foliage type (attacked or not, old or new). </p>
  <p class="Style4 retrait1" align="justify">Monitoring of populations of <em>O. trigotephras </em> (from 2005 to 2014) allows suggesting that this species has a cyclical dynamics. An outbreak was observed in 2005, followed by a retro-gradation the following years. Female fecundity decreased linearly to increase in 2012. Such behavior highlights the effect of the foliage quality of the host-plant as main factor that can affect female fecundity and so the bottom-up is the important mechanism that governed the population's dynamics of this lepidoptera, whereas egg parasitoids had a minor importance. The egg masses were parasitized by <em>Aprostocetus </em>sp. (Hymenoptera, Eulophidae) and predated by <em>Coccidiphila rungsella </em> (Lepidoptera, Cosmopterigidae). Our data on egg mortality due to natural enemies were significantly higher on <em>Q. coccifera </em> than on <em>P. lentiscus </em> when populations were at high densities (2005-2009). </p>
  <p class="Style4 retrait1" align="justify">Intra-specific and inter-specific competitions, human actions, overgrazing, wind effect (first-instar larvae disperse) and the rain (inhibits larva movement) could have an important effect on the dynamic of this insect. </p>
</p>
  <p>&nbsp; </p>
  <p>&nbsp; </p>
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
