<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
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
	font-size:18px;
}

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
    <a href="/SiteWeb/CurrentIssue/TJPP13_2/TJPP13-2.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP13_2/coverPage13-2-2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>
	<span class="Style16">- Last Issue - </span> <br>
    <a href="/SiteWeb/PreviousIssues/TJPP13-1/TJPP13-1.pdf" target="_blank"><img src="/SiteWeb/PreviousIssues/TJPP13-1/coverPage13-1-2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>	
	<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0">	<br>
	<br>
	<br>
    <span class="Style12"> Last update : January 2019            </span>
	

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

<div id="divid9"><br>
<p align="center" class="Style1"><u>- Recent Doctorates -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center"><span class="Style04"><strong><em>Recent Doctorate Theses in Plant Protection (2017/18)</em></strong><br>
  </span></p>
  <p align="center">&nbsp;</p>
  <p>
  
  <p align="justify" class="Style4 retrait1"> 
    <strong>Anissa, Lahdhiri. 2017. Weed Flora Diagnosis of crop systems. Doctorate Thesis in Sustainable Agriculture, ISA Chott-Meriem, University of Sousse, Sousse, Tunisia, 189 pp.</strong> <span class="ital">(Public Defense: 30 September 2017) </span></p>
  
  
  <p align="justify" class="Style4 retrait1"> 
 The agronomic diagnosis of the cropping systems (CS) is a crucial step, allowing their evaluation and innovation. This study is a contribution to reflection to enhance sustainability of CS in the irrigated public area of Chott-Meriem (IPA). The objective is to analyze the weed flora as an assessment indicator of CS in the Agro-ecosystem in this IPA. Firstly, we studied weed densities detected throughout the long-term experiment on cereal CS at the INRA of Dijon-Epoisses farm. Principal component analyzes (PCA) concluded that the weed flora composition is correlated with the cultural practices characterizing each CS. This result confirms our hypothesis that weeds can be a relevant indicator of CS durability. 
</p>
  <p align="justify" class="Style4 retrait1">Involving weed flora in the diagnosis requires a specific protocol, especially concerning the choice of optimal sampling unit size. Among the five studied sizes (0.05 m2, 0.1 m2, 0.2 m2, 0.4 m2 and 0.8 m2), we concluded that the quadrat of 0.2 m2 provides reliable results at a lower cost. Monitoring the evolution of weeds in three forage crops (berseem (Trifolium alexandrinum), ryegrass (Lolium multiflorum) and oats (Avena sativa)) showed that berseem was the least weeded with 57, 37 and 24 weeds/m2 in the first three surveys due to its post-emergent growth rate and its ability to fix atmospheric nitrogen. Weeds accounted for 43 and 48% of the total vegetation in oats respectively at the second and third surveys. This weed competition had a negative impact on oat biomass, which is shown by Pearson's negative correlation between weed density and oat biomass (r = -0.664, P = 0.003). The high weeding of the three crops is correlated with their weakening caused by their low establishment and neglect of their cultural preferences.</p>
  <p align="justify" class="Style4 retrait1">In a third step, we lead off the agronomic diagnosis of zucchini (Cucurbita pepo) crop management in the IPA of Chott-Meriem. Through regular monitoring of farmers, we recorded seven descriptors that are: previous crop, planting, irrigation, fertilization, weed control, crop control and yield. The unsuitable plantation date, the random irrigation and crop control, the low fertilizer inputs (11-68% N, 2-126% of P2O5 and >11% K2O) and the inadequate rotation explain the low yields (<33 t/ha). As for the agroecological diagnosis, it was based on periodic and stratified weed surveys whose analysis shows the dominance of the Therophytes species characteristic of disturbed areas. The Shannon Diversity Index has been low (<2) reflecting undiversified communities. Weed densities were high with maximums of 157, 58 and 77 plants/m2 respectively on the edge, the row and the inter-row reflecting the failure of current crop management to control these communities. The results of the agronomic and agroecological diagnoses converge to show the crop management fragility causing the CS failure in the IPA. The rational planning of crop management, at the plot scale, is a basic step to innovate these CS and promote their sustainability.    </p>
  <p align="justify" class="Style4 retrait1">Ultimately, this study, with methods and obtained results, presents an interesting methodological reflection that deserves to be extrapolated at the succession scale and at the level of other IPA for innovation. </p>
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"> 
    <strong>Cherif, Asma. 2018. The tomato leafminer Tuta absoluta (Meyrick, 1917) (Lepidoptera: Gelechiidae): 
Biological, ecological parameters and alternative control methods. Doctorate thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia, 182 pp. </strong><span class="ital">(Public Defense: 11 January 2018)
</span> </p>
  
  
  
  <p align="justify" class="Style4 retrait1"> 
 <span class="Style4 retrait1">Tuta absoluta (Lepidoptera: Gelechiidae) is an important pest of tomato crops causing significant yield losses up to 80% in newly invaded area. Obtained results of this study indicated a high genetic conformity of this pest and its susceptibility to develop in tested artificial diets. Our data showed that this pest was able to develop under different levels of temperature (21, 25 and 28�C) and relative humidity (32, 52 and 72%) as well as various host plants (tomato, potato and eggplants). This pest was able to achieve up to 4-5 flight peaks and 3-4 generations of eggs and larvae under greenhouse and field conditions. A positive correlation between some specific parameters (captured males and laid eggs, captured males and mines with larvae, captured males and total mines and mines with larvae and mines without larvae) was emphasized. The combined use of mass trapping and insecticides gave encouraging results given that problems of resistances were not found. Dose of twenty Trichogramma cocoeciae (Hymenoptera: Trichogrammatidae) tested in protected and open filed crops was the most effective in reducing the pest population. This study shows the toxicity of some insecticides (indoxacarb, spinosad�), widely used in Tunisia tomato crops, on all T. cocoeciae development stages and highlights the safety of others (azadirachtin, Bacillus thuringiensis and virus HaNPV). This study allows a better understanding of T. absoluta issue in terms of biology, population dynamics and genetic characterization. It proposes efficient control strategies when using effective insecticides with less side effects on parasitoid. Also, this research promotes a better biological control using Trichogramma mass releases. However, additional studies, are still required to test new control strategies and propose new ones in order to avoid problems of resistance as reported for example in many countries such as in Brazil.</span>  

  </p>
  
  
  
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1">
<strong> Cherif, Amira. 2018. Study of the bio-ecology of cereal midges and assessment of some control methods. Doctorate Thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia, 140 pp.</strong> <span class="ital">(Public Defense: 28 February 2018)
  </span></p>
  
  
  
  <p align="justify" class="Style4 retrait1"> 
Cereal midges are considered among the most destructive pests of wheat, barley and oat in most cereal areas of the world. These pests cause significant economic losses to cereal yields. During the present work, a survey was carried out, in north Tunisia, in order to identify and study the distribution of the different gall midge species in this area. The study of the bio-ecology of these insect pests, the impact of their damages and the evaluation of some pest control methods against these midges were also the objectives of this work.
</p>
  <p align="justify" class="Style4 retrait1">Through a molecular characterization, using two sequences of the mitochondrial DNA the cytochrome oxidase c and the 16S rDNA genes, three species of gall midges were recognized as infesting cereals in north Tunisia: wheat gall midge or Hessian fly Mayetiola destructor, barley stem gall midge Mayetiola hordei and oat gall midge Mayetiol aavenae. 
  </p>
  <p align="justify" class="Style4 retrait1">These species of midges are widely distributed in all surveyed cereal areas of north Tunisia: Bizerte, Beja, Zaghouan, Siliana and Kef, but with frequencies, infestation percentages and incidence rates higher in semi-arid regions than in sub-humid ones. During the 3 years study, highest infestations were observed in the region of Zaghouan. On the other hand, M. hordei has proved to be the most predominant gall midge in north Tunisia. </p>
  <p align="justify" class="Style4 retrait1">Populations� dynamic of the 3 gall midge species showed that adults� emergence, population densities and the duration of each developmental stage differed depending on species, years, and regions. These differences are highly dependent on climatic factors, mainly temperature and rainfall. Indeed, heavy rainfalls (more than 70 mm) could reduce gall midges� density. Likewise, low and high temperatures may decrease the emergence density of gall midge adults as observed with M. destructor. However, the number of generations and the life cycle of these insects remain basically the same. Indeed, for the three gall midge species M. destructor, M. hordei and M. avenae, 3 generations were detected annually on wheat, barley and oat crops. The first and second generations are complete and the last one is incomplete since no emerged adults were observed. Indeed, once temperatures become high (from 23�C), cereal gall midges enter in diapause and spend the summer as pupae
</p>
  <p align="justify" class="Style4 retrait1">Assessment of gall midges impact on cereal�s yield parameters has shown that for all cereal species, plant height was the most affected parameter followed by tillers number and shoot dry weight. Study of the co-occurrence of M. hordei and M. destructor on barley crops showed that M. hordei is present during all the year on barley, whereas M. destructor is only observed from March month. In a final part, the assessment of some control methods to minimize populations of these insect pests was performed.
      </p>
  <p align="justify" class="Style4 retrait1">Trials to identify sources of resistance showed that varieties containing H22, H25 and H26 genes are resistant to the Tunisian biotype of Hessian fly. On the other hand, the barley variety Kounouz was the least attacked by M. hordei compared to the other tested varieties. For crop control, our study showed that seasonal seeding of wheat and barley is recommended to minimize midge populations. Indeed, the later is the planting date, the greater are infestation percentages, incidence rates and damages of gall midges on cereal plants. On the other hand, a biennial rotation with a no-till sowing of wheat was a good combination to reduce infestation percentages of durum wheat by midge. The results obtained in the present study could be used to develop an integrated pest management program against cereal midges in Tunisia. </p>
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1">
    <strong>Nefzi, Ahlem. 2018. Valorization of two wild Solanaceae (Solanum linnaeanum and Lycium arabicum) as potential sources of bioactive molecules and biocontrol agents against Fusarium oxysporum f. sp. radicis-lycopersici infecting tomato. Doctorate Thesis in Biological Sciences, Faculty of Sciences of Bizerte, University of Carthage, Tunisia, 171 pp.</strong><span class="ital"> (Public Defense: 17 April 2018)</span></p> 
  
  
  <p align="justify" class="Style4 retrait1"> 
 As a part of the research for alternatives to the industrial products, the present work aims the valuation of endophytic fungi and plant extracts from two Solanaceae species (Solanum linnaeanum and Lycium arabicum) on tomato cv. Rio Grande plants to control Fusarium oxysporum f. sp. radicis-lycopersici (FORL) and to enhance tomato growth. The approach consists in the collection of fungal isolates from both species and the study of their endophytic capacity in tomato. Fungal isolates (used as conidial suspensions or cell-free culture filtrates), were shown able to colonize tomato tissues, as well as aqueous (15 and 30% w/v) and organic (chloroform, ethyl acetate and butanol) extracts used at 1, 2, 3 and 4% v/v were screened for their growth-promoting effect in tomato and their in vivo and in vitro antifungal potential against FORL. Results showed that, among 115 fungal isolates, recovered from the sterilized surfaces of leaves, stems, flowers and fruits from both species, 15 isolates presented similar morphological traits as the wild types and were considered as endophytes. Tested under greenhouse conditions, the isolates I74, I92, I15 and I18 were found to be the most active in improving root elongation by 83.8-91.8%, plant height by 80.5-94%, roots fresh weight by 91.3%, and aerial part fresh weight by 84-91.6% in treated tomato plants as compared to the untreated controls. These endophytes were the most bioactive in the suppression of disease severity by reducing the leaf and root alteration index by 80-90%, the vascular browning extent by 84-97.2 and FORL colony diameter by 77.2-82.1% compared to FORL-inoculated and hymexazol-treated controls. The molecular identification of the most bioactive isolates allowed their affiliation to four fungal species namely Penicillium crustosum (MF188258), Fusarium proliferatum (MF188256), Alternaria alternata (MF693801), and F. proliferatum (MF693802). Leaf aqueous extracts from both species, applied at 30% w/v (LC2 treatment), were found to be the most effective treatments in enhancing seed germination and tomato growth. In addition, they reduced disease severity by 84.6-97.5%, relative to FORL-inoculated and untreated control, and by 36.2-89.6% compared to pathogen-infected and hymexazol-treated control. FORL mycelial growth on PDA medium amended with aqueous and organic extracts of S. linnaeanum and L. arabicum varied depending on plant organs, the nature of extracts and the tested concentrations. Aqueous, chloroformic, ethyl acetate and butanol extracts were all active against FORL. The most important antifungal activity (expressed as reduction by 41.4-60.8% compared to control) was displayed by leaf butanolic extracts of both species applied at 4% (v/v). High performance liquid chromatography (HPLC) analysis performed for S. linnaeanum butanolic leaf extract revealed the presence of thirteen phenolic compounds including seven phenolic acids, four flavonoids and two stilbenes. The present study is the first one that demonstrates the possibility of valuation of these two wild Solanaceae as sources of fungal biocontrol agents and biomolecules active against FORL with bio-fertilizing and disease-suppressive effects on tomato plants.
  </p>
  
  
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"> <strong>
Abdellatif, Emna. 2018. Pseudomonas syringae as pathogen of Citrus: Insights into phenotypic and genotypic characterization. Comparative genomics and biological control. Doctorate Thesis in Phytiatry, INAT, University of Carthage, Tunisia, 200 pp.</strong><span class="ital"> (Public Defense: 14 May 2018) </span></p> 

  <p align="justify" class="Style4 retrait1"> 
Pseudomonas syringae pv. syringae (Pss) is the most polyphagous plant bacterium belonging to the P. syringae species which has become recognized as a phylogenetic complex of strains from terrestrial and aquatic habitats. In the light of this and a recent outbreak of so-called Citrus blast and Citrus black pit disease in Tunisia where Pss-like bacteria were constantly isolated, the aim of our study was to investigate if Pss caused this Citrus disease, and if so, to study the disease and its causal agent in depth. The emergence of Citrus blast and black pit in the Tunisian Citrus orchards was observed as early as the spring of 2011. A collection of bacteria with colony morphology similar to type strain of Pss was obtained and characterized. Samples were collected mostly from fields located in the North of Tunisia where disease symptoms were expanding and less from the Center where the disease was virtually absent through 2013-2015.
</p>
  <p align="justify" class="Style4 retrait1">Based on phenotypic tests (LOPAT and GATTa) and genetic studies (16S rRNA, rep-PCR, PCR-MP) the causal agent was confirmed to be Pss. As more recently Multi Locus Sequence Analysis (MLSA) was described as a reliable technique for species delineation and strain identification in Pseudomonas, we used it for a better species classification in comparison to strains from various countries and hosts. Overall, fingerprinting techniques and housekeeping genes diversity analyses showed that Pss strains from Citrus in Tunisia are homogenous without any geographic distinction and that they are closely related to the LMG5694 Pss strain isolated from Citrus sinensis from Greece in 1962. An eventual diversity was noticed based on the host of isolation like almond. Whole-genome sequences of two Pss strains from Citrus EC33 (from Tunisia) and LMG5496 (from Greece), is providing valuable information on the taxonomic relationships between the Citrus strains and Pseudomonas strains from various hosts. Average nucleotide identity showed a strong correlation with MLSA. Furthermore, in planta pathogenicity testing allowed fulfilling Koch�s postulates and to determine Citrus spp. cultivar susceptibility among the most cultivated ones.
  </p>
  <p align="justify" class="Style4 retrait1">Additionally done, characterization of strains showed that our strains produce the bacterial toxin syringomycin in vitro and they also have the genes syrB and syrD needed for this toxin production. Studies of the population structure using a principal component analyses based on copper sensitivity in vitro and detection of resistance and effector protein genes revealed a remarkable degree of congruence with the previous genetic and genomic clustering.    </p>
  <p align="justify" class="Style4 retrait1">The detection of a Pss Citrus population resistant to copper during our study led to the search for an alternative sustainable control strategy using epiphytic antagonistic bacteria from the same phyllosphere as the pathogenic ones. Potential antagonistic bacteria belonging to Bacillus sp. and Pseudomonas spp. (P. moraviensis, P. korensis and P. fluorescens) were identified. </p>
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"><strong>  
Ben Amira, Maroua. 2018. Study of mycoparasitic relationship between Trichoderma harzianum and Fusarium solani in Olive trees: Molecular and functional characterization of aquaporins from Trichoderma harzianum. Doctorate Thesis in Biological Sciences, Faculty of Sciences of Bizerte, University de Carthage, Tunis, Tunisia; Clermont Auvergne University, Clermont Ferrand, France, 96 pages.</strong> <span class="ital">(Public Defense: 24 May 2018)
</span></p> 

 
    <p align="justify" class="Style4 retrait1"> 
Biological disease control through the use of microorganisms has a great potential for future use in integrated pest management. In a multidisciplinary and fundamental context of molecular physio-phytopathology and to provide solutions for the actors in the olive profession and consumers, we have been studying the activity of a fungal biocontrol agent, Trichoderma harzianum (strain Ths97) against the olive tree pathogen Fusarium solani (strain Fso14), which causes major problems for olive production in Tunisia and elsewhere. The study consists of two parts. In the first part, we have demonstrated that Ths97is a biocontrol agent effective against F. solani Fso14 pathogen. Induction of plant defense responses by Ths97 was shown to be partly responsible for the biocontrol effect. In vitro tests further showed that Ths97 develops mycoparasitic activities towards F. solani Fso14, by forming infection structures such as hyphae windings and wedges, appressoria and papillae. In the second part of the study, we investigated the Major Intrinsic Proteins (MIP) superfamily in the Trichoderma genus. This multigenic family has never been investigated in a hyperparasitic fungal species. Seven MIP members are present in T. harzianum and are classified into 3 subgroups: AQP, AQGP and XIP. Their three-dimensional structures and their putative involvement in transport of water and certain polyols have been examined. Finally, their transcription profiles were monitored in Ths97 in planta in antagonistic situations and in vitro in a parasitic situation with Fso14 and show that 4 MIP are expressed and regulated differentially during the interaction. Our work has shown that Ths97 must be considered as a biological control agent and biostimulator of plant defenses, and that MIPs are involved in the trophic relationships between T. harzianum and the environment. These data contribute to the further development of T. harzianum as an efficient biocontrol agent for sustainable protection of olive trees in Tunisia and around the world.  
  </p>    
 

<hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1">   
    <strong>El Hajji, Lobna. 2018. Pathogenicity, identification of Meloidogyne population fungal mycoflora infecting tomato and management method. Doctorate Thesis in Agronomic Sciences (Plant Protection and Environment), ISA Chott-Mariem, University of Sousse, Chott-Mariem, Tunisia, 213 pp</strong>. <span class="ital">(Public Defense: 27 June 2018)</span></p>  

 
  
    <p align="justify" class="Style4 retrait1"> 
The field investigations carried out in different areas in Tunisia, producing tomato infested by root-knot nematodes revealed the occurrence of three species of Meloidogyne. M. incognita (40%) and M. javanica (37%) were the most prevalent species in different study areas. M. arenaria (6,63%) was found only on three sites; Monastir (12%), Sousse (33,33%) and Kebili (21,43%). The morphological identification of fungi associated with Meloidogyne infestation showed the occurrence of Fusarium genus with an average frequency of 14,2%.  The specific diversity showed that F. oxysporum commonly isolated in soil and root matrices with an average frequency of 11,3% on all tomato plots. However, F. solani (6%) was less abundant. The screening of fungal microbiote revealed the prevalence of Aspergillus, Trichoderma and Penicillium genera. The fungal diversity analysis including Shannon-Wienner's and Simpson index showed that mycoflora varied within sampling seasons and prospection localities. The multi-variate analysis (NMDS and CCA) showed the strict correlation between environmental factors in particular temperature, humidity and the fungal community distribution.</p>
    <p align="justify" class="Style4 retrait1">The interaction tests between Meloidogyne javanica and Fusarium oxysporum lycopersici (FORL and FOL), characterized morphologically and by molecular tools, confirmed the synergetic relation between the two pathogens on susceptible and resistant tomato cultivars. The root-knot nematodes infection predisposed resistant host plant to ulterior infection by Fusarium. The simultaneous inoculation by tow pathogens or the nematode inoculated before the fungi caused wilting and browning vascular, symptoms not shown with single inoculation by fungi. The root knot nematode incidence on plant host was greater in concomitant inoculation than sequential one. The co-inoculation of susceptible cultivars by two pathogens increased significantly the Fusarium wilt severity.The interaction mechanism involved several factors as the resistance/susceptibility of plant host, inoculation time of each pathogen, Fusarium race and Meloidogyne virulence.  </p>
    <p align="justify" class="Style4 retrait1">The disease complex of root-knot nematode-Fusarium evaluated on three tomato cultivars with different resistance levels (Riogrande, Colibri and Firenze) showed differential response between cultivars and synergetic relation occurred independently of resistance degree. After the co-infection by RKN and FOL, the enzymatic activities of peroxidase (POX), catalase (CAT), polyphenol-oxidase (PPO) and superoxide dismutase (SOD) were greater in resistant cultivar than susceptible one. The quantification of proteins content differed with pathogens and resistance degree of tomato cultivars. The co-infection enhanced significantly proteins, total phenol and total sugar contents in roots. At late stage, this co-infection reduced significantly mineral nutrients concentrations (Cu, Zn, Mn, and Fe) in roots of all tested tomato cultivars (susceptible, moderate resistant and resistant). Although, the individual inoculation by root knot nematode increased the Cu concentration on roots and the individual inoculation by FORL enhanced significantly Zn contents on roots compared with healthy control.  After cytological sections of tomato roots co-infected by two pathogens, results showed that plant host defense may be started at early stage, 7 days post- inoculation. The defense could be provided either by hypersensitivity reaction or mechanical barrier following suberin and structural protein synthesis. The co-infection by both pathogens promoted the colonization of cortex cells by fungal hyphae which invaded epidermal cells. The comparative qualitative proteomic approach showed the modification of root proteome at early infection stage reflecting induced response of plant host towards separated or associated infection by pathogens.    </p>
    <p align="justify" class="Style4 retrait1">The fungal diversity richness was explored for researching new biological control candidates.Ten fungi genera tested for their antagonistic activities either against M. javanica and/or F. oxysporum f. sp. lycoperisici. The results demonstrated that five genera (Paecilomyces, Lecanicillium, Penicillium, Pochonia and Trichoderma) exhibited a notable nematicide activity. However, the fungicide potential was limited to Trichoderma and Penicillium. The scanning electronic microscopic observations (SEM) showed that Trichoderma and Lecanicillium could broke the nematode cell wall and penetrate inside egg of M. javanica. Furthermore, the Trichoderma isolates coiled along F. oxysporum mycelium and dissolved cells wall. These isolates were identified by molecular analysis as T. harzianum, T. viride and T. asperellum. These species were tested for nematicide and fungicide effect in vitro and in vivo under controlled conditions. The biocide effect in vitro of filtrate culture of these three species differed between different concentrations. The highest culture filtrate concentrations (50, 75 et 100 %) of Trichoderma species inhibited the mycelium growth of F. oxysporum and egg hatching and caused the considerable mortality of M. javanica after 72 h of exposition. The treatment of tomato plant by three Trichoderma species improved the plant growth and decreased the disease incidence caused by nematode and/or pathogen fungus. The mycelium proteome sequencing of three Trichoderma species revealed that several proteins responsible to their action mode like effect proteins (PR proteins) responsible of stimulation of plant host resistance, stress oxidative enzymes, hydrolytic enzymes and antibiotics. The Trichoderma fungus exhibited the potential of combining several modes of action like competition, antibiosis and myco-parasitism proving its use as promoting biological control candidate. </p>
    <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"><strong> lhem Guesmi-Mzoughi 2018. Characterization and pathogenicity of nematofauna associated to olive in Tunisian orchards. Doctorate Thesis in Agronomic Sciences (Plant Protection and Environment), ISA Chott-Mariem, University of Sousse, Chott-Mariem, Tunisia, 217 pp.</strong> <span class="ital">(Public Defense: 4 July 2018)
  </span> </p>  

 <p align="justify" class="Style4 retrait1"> 
In a new view, studies were conducted to determine the structure and diversity of nematode communities associated to olive trees in Tunisia. Surveys have interested 123 olive orchards, in the mainly known regions for olive culture, located from the North to the Center of Tunisia. In these studies, 17 genus of plant parasitic nematodes were identified which are Meloidogyne, Heterodera, Rotylenchulus, Pratylenchus, Zygotylenchus, Longidorus, Xiphinema, Trichodorus, Criconemoides, Paratylenchus, Helicotylenchus, Rotylenchus, Amplimerlinius, Merlinius, Tylenchorhynchus, Neodolichorhynchus and Tylenchus. Free nematodes associated to olive were Rhabditidae, Cephalobidae (bacterivores), Aphelenchidae, Aphelenchoididae, Filenchus spp. (fungivores), Aporcelaimidae (omnivores) and Mononchidae (predators).
</p>
 <p align="justify" class="Style4 retrait1">Ecological studies showed that the structure and diversity of nematode communities depends on olive orchard modalities and intensification of soils with the irrigation and the presence of cover crops. The intensification of olive orchards enhanced the multiplication of Meloidogyne and Pratylenchus. Soil physico-chemical properties have influenced the nematode community composition. The abundance of Pratylenchus is positively related to the conductivity, clay and silt contents and exchangeable K. However, the abundance of Meloidogyne is positively related to sand content and negatively related to silt content.
  </p>
 <p align="justify" class="Style4 retrait1">Plant parasitic nematode community structure was variable among the regions. It was more diversified in the Center with the intensification of soils. This diversity was studied with the identification of nematode species by morpho-biometric and molecular analysis. In total, 19 species of plant parasitic nematodes were identified which are Meloidogyne javanica, M. incognita, M. arenaria, Heterodera mediterranea, Pratylenchus oleae, Zygotylenchus guevarai, Helicotylenchus oleae, Rotylenchus goodeyi, R. incultus, R. eximius, Tylenchorhynchus mediterraneus, Longidorus africanus, L. euonymus, L. glycines, Xiphinema conurum, X. italiae, X. meridianum, X. pachtaicum and X. robbinsi. P. oleae is a new species identified and 8 species are identified for the first time on cultivated olive which are Rotylenchus goodeyi, R. incultus, R. eximius, Longidorus euonymus, L. glycines, Xiphinema conurum, X. meridianum and X. robbinsi. 
    </p>
 <p align="justify" class="Style4 retrait1">Meloidogyne was prevalent in olive orchards visited. Therefore, a pathogenicity experiment was conducted under controlled conditions to evaluate the reaction of 4 olive cultivars, the most cultivated in Tunisia, Chemlali, Chetoui, Koroneiki and Arbequina against M. incognita. The inoculation rates tested are 10, 15 and 20 eggs and J2/ml of soil. No disease symptoms on aboveground plant parts were observed with the three inoculation rates. Although, the presence of root galls, the reproduction factor values were less than 1.0. The cultivars tested, except Koroneiki, seem to be resistant to M. incognita.      </p>
 <p align="justify" class="Style4 retrait1">In order to control the most important and prevalent plant parasitic nematodes, two experiments were conducted in two olive orchards which one is infested with P. oleae and the other with M. javanica. The biological products tested are Verticillium leptobactrum (60 X 107 de propagules/tree), Vertimec (0,5 ml diluted 2 liters of water/tree) and Novibiotec 7996 (30 ml diluted in 30 liters of water/tree) compared to a non-treated control. These products were not efficient against P. oleae. However, Novibiotec and V. leptobactrum have significantly reduced the population of M. javanica compared to the control. </p>
 <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"> 
  </strong></p> 
  
  
  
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
