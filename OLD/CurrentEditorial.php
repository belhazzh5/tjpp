<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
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
.Style48 {
	font-family: Tahoma;
	font-size:20px;}
.style49 {font-size: 14px}
.style51 {font-size: 12px}
.style52 {font-size: 18px}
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

<div id="divid7">
<br>
<p align="center" class="Style1"><u>- Current Editorial -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style48"><a name="_GoBack"></a><strong><em>Guest Editorial </em></strong></p>
  <p align="center" class="Style48"><strong> </strong></p>
  <table width="745" border="0" align="center">
    <tr>
      <td width="53"><div align="center"></div></td>
      <td width="627"><div align="center"><span class="Style40"> <em> Old data with new uses: the host reproduction number for fruit fly management and trade</em></span>       &nbsp;</span></div></td>
      <td width="51"><div align="center"></div></td>
    </tr>
  </table>
  <p align="center" class="Style48">&nbsp;</p>
  <p align="center" class="Style4"><em> </em></p>
  <p>
  <p align="justify" class="Style4 retrait1 ital">Fruit flies are the most significant insect pest in the fruit industry and are present on all continents except Antarctica. Most countries have endemic fruit flies to manage and to minimize fruit damage due to fruit flies. Importers need good quality and uninfested fruit, and exporters of traded fruit must create confidence that these commodities do not contain immature stages of fruit flies. Additionally, countries must be alert to incursions of exotic fruit flies and early warning surveillance is used by many countries. </p>
  <p align="justify" class="Style4 retrait1 ital">These activities (surveillance, management, and trade) must continue in a world where the number of acceptable pesticides is declining, where the carbon footprint of commodities is becoming more important, and where our climate is changing. So, the operating environment for fruit production and trade is changing, and historical management strategies are being challenged. There is merit in revisiting what we do and assessing if this is still the best way.</p>
  <p align="justify" class="Style4 retrait1 ital">There is much historical data available and can be used to modify what we do. One area of merit is to re-assess risk provided by different hosts that support the production of large pest populations. It has long been known that different host fruit have different capacities to support different levels of fruit fly populations. Historically, these hosts were called “good” hosts or “poor” hosts although the quantification of these terms was not done until recently. </p>
  <p align="justify" class="Style4 retrait1 ital">In a literature review of tephritids in the Pacific region, hosts were ranked into five categories using published data on infestations. These categories were termed the host suitability index and provided guidance on host suitability ranging from 0.1 to >100 adults per kg. Field harvested fruit is more likely to provide more realistic data, compared to artificial laboratory experimental conditions. These five categories were based on the number of tephritid adults that emerged from a kilogram of fruit. This metric was recently termed the host reproduction number or HRN.</p>
  <p align="justify" class="Style4 retrait1 ital">An understanding of HRN can provide insights into tephritid management strategies. There are three important work areas for HRN. The first is surveillance. Surveillance traps should be placed in hosts with a high HRN because these hosts are likely to support higher adult populations and hence adults are more likely to enter traps sooner. In monoculture orchards, this is not an option. However, many farms have home orchards and these hosts need to be monitored and treated similarly to the commercially produced fruit. </p>
  <p align="justify" class="Style4 retrait1 ital">In management, there are several factors that might be combined to provide a better management outcome. Tephritids are arboreal pests and generally fly from tree to tree; they do not move or disperse in the same way as aphids. Many tephritids are attracted to shapes and colors and make short hopping flights between trees. Flies spend much of their time in non-flight activities. They are not known to fly over pastures as they know there is no fruit in gramineous plants. In temperate climates, tephritids usually fly or disperse less than 500m in their lifetime. This dispersal distance is less clear in tropical environments. All flies seek water and sustenance in trees, and use leaves to hide from predators. Mature males look for mating sites while mature mated females look for egg laying opportunities. So, tephritids use these tree corridors of non-commercial hosts for dispersal and potential population expansion.  </p>
  <p align="justify" class="Style4 retrait1 ital">Often, tree corridors contain many and different host species with their different capabilities to support tephritid populations. Most tree corridors are not managed or treated with pesticides. Therefore, fruit producers need to be aware of the higher HRN hosts in tree corridors and act to minimize the capacity of tephritids to enter their properties. Tree corridor hosts that produce 200 adults per kg should be treated differently to hosts that support 2 adults per kg.  Ideally, higher HRN hosts should be removed (poisoned or cut down) to prevent an annually reoccurring problem. Alternatively, these trees should be fruit stripped before fruit is susceptible to egg laying. If these trees provide other valuable merits to a community, then these trees should be treated the same way as commercial produce.</p>
  <p align="justify" class="Style4 retrait1 ital">The third potential work area is in new trade protocols. Currently, most produce must undergo end point disinfestation for fear that some eggs or larvae are present in fruit. Usually, these trade protocols are required to be equivalent to probit 9 at least. However, this requirement assumes that all fruit and fruit infestation is the same. The published HRN data for Africa indicates that this is not true. Would all commodities (with a low HRN or a high HRN) require the same end-point treatment to achieve the same level of confidence?</p>
  <p align="justify" class="Style4 retrait1 ital">The end point treatments are not a fix-all for every commodity in all growing conditions. What if growers could achieve the same level of confidence without the endpoint treatment? One of the newer International Standards for Phytosanitary Measures is the “Systems Approach” where several independently acting risk mitigation techniques can be combined to minimize the risk of infestation. A systems approach may include intense pest exclusion on the property boundary (such as male annihilation technique), surveillance in production blocks, preharvest fruit inspection, examination of reject fruit for infestation, and HRN to demonstrate that the commodity has a low likelihood of infestation. A systems approach may decrease the need for methyl bromide, a recognized greenhouse gas. Another end point treatment uses temperature control for about 3 weeks, but this treatment has a large carbon footprint. Some countries are increasing concerned that these large carbon footprint commodities are contributors to climate change. Given global concerns about climate change, these end-point treatments may be less preferred, compared with previous decades.</p>
 <p align="justify" class="Style4 retrait1 ital">HRN has several areas where surveillance scientists, fruit fly managers and market access regulators could benefit from increased HRN knowledge. Hence, there is merit in scientists collecting more information in the HRN format for more commodities. Additionally, the role of environmental conditions on HRN metrics needs to be evaluated. For instance, altitude reportedly influences HRN in several species. In the future, HRN knowledge could assist tephritid scientists to change how they do their business.  </p>

  <p align="justify" class="style51"><br>
  </p>
  <p align="right" class="Style4 retrait1"></p> <br>

  <p align="right" class="Style4 retrait1"><strong><em>
Dr. Bernie Dominiak,<br>
Scientific Publications Coach, Chief Scientist Branch<br>
Department of Primary Industries, Adjunct Fellow Macquarie University<br>
<br>
</em></strong></p>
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
