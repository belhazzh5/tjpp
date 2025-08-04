<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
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
    <a href="/SiteWeb/CurrentIssue/TJPP15_2/TJPP15-2.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP15_2/coverPage15_2.png" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>
	<span class="Style16">- Last Issue - </span> <br>
  <a href="/SiteWeb/CurrentIssue/TJPP15_1/TJPP15-1.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP15_1/coverPage15_1.png" width="100" height="141" border="0"></a>	<br>	<br>
	<br>	
	<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0">	<br>
	<br>
	<br>
    <span class="Style12"> Last update : March 2021            </span>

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
  
<div id="divid9"><br>
<p align="center" class="Style1"><u>- Recent Doctorates -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style04"><strong><em>Recent Doctorate Theses in Plant Protection (2019/20)</em></strong><br>
  </p>
  <p align="center">&nbsp;</p>
  <p align="justify" class="retrait1 Style4"><strong>Behi, Fatma, 2019. Citrus’ aphids in Cap Bon region in Tunisia: Inventory, essential oil fight and study of the feeding and orientation behavior. Doctorate Thesis in Biological Sciences (Biology). Faculty of Sciences of Bizerte, University of Carthage, Tunis, Tunisia, 150 pp.</strong> <span class="ital">(Public Defense: 16 September 2019).</span></p>
  <p align="justify" class="Style4 retrait1">Aphids are threatening sup sucking pests causing damages on more than 4000 economic crops through sieve punction and disease transmission. On citrus, they are responsible of important yield drops due essentially to virus transmission such <span class="ital">Citrus tristeza virus</span> CTV. Generally, chemical insecticides are used against aphids but those are developing more and more resistances and the chemical products used are criticized essentially for their harmful effects on human, environment and non-target organisms. The aim of this work is firstly to update the inventory of citrus aphids, their dynamic and natural enemies, in an orchard of Cap Bon region in Tunisia. The results showed a reduction in aphid diversity, only 4 species were found during 2014-2016 when 10 did in 1991-1992. Two key species i.e. <span class="ital">Aphis spiraecola</span> Patch and <span class="ital">Aphis gossypii</span> Glover were identified. They were characterized by high and continuous occurrences with population picks in spring and autumn. Highly polyphagous, resistant to chemical insecticides and vectors of numerous viral diseases, both identified species are threatening for Tunisian citrus. Concerning aphids’ enemies, four species of parasitoids and two of predators were identified. An increase of hyperparasitism was unluckily reported. The results were discussed and linked to intra- and inter-specific competition, and climatic changes.</p>
 <p align="justify" class="Style4 retrait1">Then, the aphid species identified as key species on citrus in Cap Bon region were used to evaluate the insecticidal effect of two essential oils EO in the aim to meet the second object of this work that is to find a green alternative to chemical insecticides used against citrus aphids. The aphicidal effect of two EO of <span class="ital">Mentha pulegium L.</span> and Pistacia lentiscus L. was evaluated against<span class="ital"> A.</span> <span class="ital">spiraecola</span>,<span class="ital"> A.</span> <span class="ital">gossypii</span> and <span class="ital">Myzus persicae</span> Sulzer, a passing aphid on citrus but possible vector of several diseases. The EO of M. pulegium, rich in pulegone (45.89%), cis-menthone (23.25 %) and trans-menthone (14.73 %), was highly efficient against aphids with mortality rates of 98%, 94% and 86% for <span class="ital">A. spiraecola, A</span>. gossypii and <span class="ital">M. persicae</span>, respectively. For<span class="ital"> P. lentiscus</span> EO, rich in α-pinene (28.57%), β-myrcene (21.03%) and L-limonene (6.97%), the mortality rates were 52%, 70% and 76% obtained on the same sub-cited aphids, respectively. No difference was observed between the toxicities of the EO and the chemical product based on imidacloprid, commonly used against citrus aphids. When tested on <span class="ital">M. persicae</span>, the EO were mixed and used to test a possible synergy between them but no synergism effect was observed. In the aim to explain how the EO act on aphids, a study on the effect of both <span class="ital">M. pulegium</span> and<span class="ital"> P. lentiscus</span> EO on the feeding and orientation behavior of<span class="ital"> A. spiraecola</span>, <span class="ital">A. gossypii </span>and <span class="ital">M. persicae</span> was performed. A dual choice test was conducted in a static olfactometre to observe the aphid orientation behavior. No EO effect was noticed on the attractiveness of the plants to aphids. Then, the electrical penetration graph EPG was used to monitor the phloem and xylem sap consumption by aphids feeding on EO treated plants. The results exhibited an important feeding deterrence with changes in salivation and ingestion patterns due to EO application which disturbs their feeding time and quality. </p>
 <p align="justify" class="Style4 retrait1">Overall, the results obtained were encouraging but steel need further studies to test the efficiency of EO against aphids in open field crops and to evaluate their effect on the auxiliary and non-target fauna. Also, formulation and standardization of the application method of the EO stay not fully studied and needs further investigations.</p>

  <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Ben Slama, Houda.  2019. Screening of Limoniastrum monopetalum endophytic bacterial communities for versatile and multifunctional biocontrol agents against Fusarium diseases. Doctorate Thesis in Biological Sciences, Faculty of Sciences of Sfax, University of Sfax, Tunisia, 201 pp. </strong><span class="ital">(Public Defense: 18 October 2019).</span></p>
  <p align="justify" class="Style4 retrait1">Halophyte <span class="ital">Limoniastrum monopetalum (L.) </span>Boiss. is an evergreen shrub inhabiting Mediterranean region; it has well-documented phytoremediation potential for metal removal from polluted sites. It is also considered as medicinal halophyte with potent activity against plant pathogens. Therefore,<span class="ital"> L. monopetalum</span> represents a suitable candidate for isolating endophytic microbiome members. Selected for biocontrol abilities, these endophytes may represent multifaceted and versatile biocontrol agents against plant pathogens in addition to PGP and plant protection against abiotic stresses. In this study 117 root, bacterial endophytes including Gram-positive (<span class="ital">Bacillus</span> and <span class="ital">Brevibacillus</span>), Gram-negative (<span class="ital">Proteus</span>, <span class="ital">Providencia</span>, <span class="ital">Serratia</span>, <span class="ital">Pantoea</span>, <span class="ital">Klebsiella</span>, <span class="ital">Enterobacter</span>, and <span class="ital">Pectobacterium</span>) and actinomycete Nocardiopsis genus have been recovered from <span class="ital">L. monopetalum</span>. The collection showed relevant direct and indirect PGP features including growth on nitrogen-free medium, phosphate solubilization, and auxin biosynthesis, as well as resistance to damaging metal and xenobiotic stress. Several high biocontrol ability bacteria proved also endowed with high levels biocontrol abilities against bacterial (<span class="ital">Agrobacterium tumefaciens</span> MAT2 and <span class="ital">Pectobacterium carotovorum</span> MAT3) and fungal (Alternaria alternata XSZJY-1, <span class="ital">Rhizoctonia bataticola</span> MAT1 and <span class="ital">Fusarium oxysporum</span> f. sp. <span class="ital">radices-lycopersici</span> FORL) highly damaging phytopathogens. Further screening was conducted against 5 F. oxysporum f. sp. <span class="ital">albedinis</span> strains LMA1-LMA5, it yielded 4 bacterial isolates named BFOA1-BFOA4. These bacteria also proved very active against 16 Fusarium isolates belonging to four species <span class="ital">F. oxysporum</span>,<span class="ital"> F. solani</span>,<span class="ital"> F. acuminatum</span> and <span class="ital">F. chlamydosporum</span>. Isolates BFOA1-BFOA4 had the ability to grow at temperatures up to 35°C, pH range of 5-10, and tolerate high concentrations of NaCl and up to 30% PEG. Phylogenomic analysis of BFOA1-BFOA4 isolates indicated that they all belong to <span class="ital">Bacillus</span> <span class="ital">halotolerans</span> that could, therefore, be considered as warden against Fusarium infection in plants. This outcome is crucial for the targeted oasis ecosystem where Fusarium is a significant threat targeting approximately all plant types in the oasis such as date palms, olive trees and annual/pluriannual including tomato and potato among other plants.</p>
  <p align="justify" class="Style4 retrait1">A highly promising candidate<span class="ital"> B. halotolerans</span> BFOA1 with high PGP, biocontrol, metal and antibiotic resistance was subsequently selected for in planta assays (olive tree, potato, and tomato) of biocontrol on a collection of 16 highly damaging Fusarium species. Comparative genomics allowed to functionally describe the open pan-genome of <span class="ital">B. halotolerans</span> and LC-HRMS and GCMS analyses allowed the description of diverse secondary metabolites including pulegone, 2-undecanone and germacrene D with important antimicrobial and insecticidal properties. In conclusion,<span class="ital"> B. halotolerans</span> could be used as efficient bio-fertilizer and bio-control agent in semi-arid and arid ecosystems.</p>
  <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
 
  <p align="justify" class="retrait1 Style4"><strong>Ghrissi, Ibtihel. 2019. Bio-ecology of the pistachio bark beetle, Chaetoptelius vestitus Muls & Rey (Coleoptera: Curculionidae): Chemical ecology and insect behavior. Doctorate Thesis in Biological Sciences (Ecology), Faculty of Sciences of Gabès, University of Gabès, Gabès, Tunisia, 150 pp.</strong> <span class="ital">(Public Defense: 24 October 2019).</span></p>
   
  <p align="justify" class="Style4 retrait1">In Tunisia, the pistachio tree is an important species in fruit crops. However, it is subject to attacks by pests such as the bark beetle <span class="ital">Chaetoptelius (Hylesinus) vestitus </span>(Muls & Rey) (Coleoptera: Curculionidae). <span class="ital">C. vestitus</span> is an important pest of pistachio in the Mediterranean basin. In recent decades, it has invaded almost all production areas. The development of a control strategy requires a perfect morphological identification as well as the pest bio-ecology. The living adults of <span class="ital">C. vestitus</span> are particularly difficult to differentiate between sexes, because the external morphological characteristics are quite similar between the two sexes. This difficulty remains as an obstacle to ecological and ethological studies. In this study, the sex characteristics of <span class="ital">C. vestitus</span> were examined and we reported a reliable method for sexing live adults of <span class="ital">C. vestitus</span>. The female carries out the construction of the maternal gallery and can deposit up to 68 eggs. The sexual sex ratio for C. vestitus in Tunisia is 1. Five larval stages were determined in <span class="ital">C. vestitus</span>. After pupation, newly formed adults begin to fly from infested branches.<span class="ital"> C. vestitus</span> develops one generation per year in the study areas. The wintering of<span class="ital"> C. vestitus</span> occurs mainly in larval forms with the presence of some nymphs. However, attacks vary depending on the maintenance and irrigation status of the pistachio orchards. With regard to the chemical ecology of this pest, the study of the behavior of the insect in an olfactometer in Y, showed that male adults emit a specific odor that attracts both males and females. On the other hand, females emit a specific odor that attracts especially males. GC analysis of natural odor extracts from<span class="ital"> C. vestitus</span> males and females revealed that females specifically emit four chemical compounds. These compounds are probably the pheromonal package released by the insect. So, we can assume that among these four products, one of them plays the role of sexual pheromone in<span class="ital"> C. vestitus</span>. Olfactometric analyzes indicate that the odor of feces and green buds caused by bark beetles could be used as bait to capture adults in monitoring or control as part of the development of new pest control programs.</p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Cheffi, Manel. 2019. Isolation, characterization and purification of bacterial biofungicides to fight some olive tree pathogenic fungi (Olea europaea L.). Doctorate Thesis in Biological Engineering, National School of Engineers of Sfax, University of Sfax, Tunisia, 206 pp.</strong> <span class="ital">(Public Defense: 24 December 2019).</span></p>
    
  
  <p align="justify" class="Style4 retrait1">Pathogenic fungi always cause considerable agronomic and economic losses on several crops. Chemical treatments while harmful to environment and human health proved little or no impact against them. Recently, biocontrol bacterial species are used to cope with pathogen and hold promising prospects towards sustainable and eco-friendly agricultural practices. Olive trees prone to Verticillium and Fusarium disease outbreaks are suitable for habitat-adapted symbiotic strategies to recover pathogens biocontrol agents. Using this strategy, olive tree associated microbiome represents a valuable source for microorganisms promoting plant growth and healthy benefits in addition of being biocontrol agents against oomycete and fungal diseases. Isolation, characterization and screening of root microbiome of olive trees against numerous Phytophthora and other fungal pathogens led to the identification of <span class="ital">Bacillus</span> <span class="ital">velezensis</span> OEE1, with PGP abilities and strong activity against major oomycete and fungal pathogens especially against <span class="ital">Fusarium solani</span> and <span class="ital">Verticillium dahlia</span> with inhibition rate exceeding 80%. Phylogenomic analysis of strain OEE1 showed that <span class="ital">B. velezensis</span> suffers taxonomic imprecision that blurs species delimitation affecting their biofertilizers practical use. Genome mining of several B. velezensis strains available in GenBank highlighted wide array of PGPB features, metal and antibiotic resistance and degradation ability to phytotoxic aromatic compounds. Strain OEE1 harbors large repertoire of secreted and volatile secondary metabolites. Comparative genomics indicated that <span class="ital">B. velezensis</span> harbors a core genome endowed with PGP features and accessory genome encoding diverse secondary metabolites. GC-MS analysis of OEE1 VOCs and LC-HRMS analysis of secondary metabolites identified numerous molecules with PGP abilities or known to interfere with pathogen development. Moreover, B. velezensis OEE1 proved effective in protecting olive trees against <span class="ital">Fusarium</span> and <span class="ital">Verticillium</span> wilts in greenhouse experiments. Efficacy of OEE1 to suppress <span class="ital">Verticillium</span> wilt of olive tree was evaluated also under field conditions. This experiment revealed that <span class="ital">B. velezensis</span> OEE1 significantly decreased final mean disease severity index (FMS), percentage of dead plants (PDP) and area under disease progress curve (AUDPC) and reduced similarly microsclerotium density in the naturally infested soil. Our strategy provides an effective mean for isolation of biocontrol agents against recalcitrant pathogens and their genomic analysis provides necessary clues towards their efficient implementation as biofertilizers.</p>
  <span class="Style4 retrait1">
  <hr style="color:#ccc; width:50%;">
  </span>
  <p align="justify" class="retrait1 Style4"><strong>Zaâgueri, Takoua. 2020. Molecular identification and characterization of viral species responsible for hard watermelon syndrome in Tunisia. Doctorate Thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia, 100 pp</strong>. <span class="ital">(Public Defense: 25 February 2020).</span></p>
  <p align="justify" class="Style4 retrait1">The hard watermelon syndrome has been reported since 1994 in Tunisia affecting several highly productive regions of this fruit. It manifests as a chlorosis on the rind, and the presence of very hard white parts in the flesh making the fruit inedible and unmarketable. Since its existence, it has caused significant yield losses of up to 70%. To determine its etiology, symptomatic samples collected between 2005 and 2016 were selected. The rolling circle amplification allowed the determination, for the first time in Tunisia, of the infection of watermelon by the mastrevirus "Chickpea chlorotic dwarf virus, CpCDV". The complete genome sequence was submitted to the GenBank databases under accession number: KX580024. This virus was detected by PCR in 84% of fruit and leaf samples collected from different regions and during different years.</p>
  <p align="justify" class="Style4 retrait1">In order to identify viruses infecting fruits showing hard watermelon syndrome, RNAs extracted from symptomatic watermelon fruits were subjected to small RNA sequencing by Next Generation Sequencing (NGS). The results of the de novo assembly were able to identify three viruses: Chickpea chlorotic dwarf virus (CpCDV, Mastrevirus); Watermelon mosaic virus (WMV, Potyvirus) and a new virus of the genus Amalgavirus. The validation of these results by PCR and RT-PCR showed that only the CpCDV virus has been present in all the hard fruit samples.</p> 
  <p align="justify" class="Style4 retrait1">The "Koch's postulates" test realized by agro-infection using the infectious clone generated from 1.8 mer of the complete genome of CpCDV showed that this virus is capable of causing symptoms on fruits identical to those observed in the open field. These results, combined with those obtained by high-throughput sequencing, indicate that CpCDV is the etiological agent of the "hard watermelon syndrome".</p>
  <p align="justify" class="Style4 retrait1">Surveys done on the emergence of CpCDV on new vegetable species have shown, for the first time in Tunisia, the infection of tomato with this virus. Sequencing of the complete genome revealed that it is the same virus strain identified from watermelon: CpCDV-A. The infectivity test performed on tomato plants by agro-infection, verified by PCR and molecular hybridization, demonstrated the ability of CpCDV to replicate in tomato leaf and fruit tissues. The fruits from these infected plants showed an anomaly in shape and a hardening of the flesh, recalling that of the hard watermelon syndrome.</p>
   <span class="Style4 retrait1">
  <hr style="color:#ccc; width:50%;">
  </span><span class="Style4 retrait1">  </span>
  <p align="justify" class="Style4"><strong>Chihaoui, Sabrine. 2020. Implementation of an integrated management for the eradication of the red palm weevil Rhynchophorus ferrugineus (Olivier, 1790) (Coleoptera: Dryophthoridae) on Phoenix canariensis Hort. ex Chabaud, 1882 in Tunisia. Doctorate Thesis in Agronomic Sciences (Plant Protection), INAT, University of Carthage, Tunis, Tunisia, 156 pp.</strong> <span class="ital">(Public Defense: 18 March 2020).</span></p>
  <p align="justify" class="Style4 retrait1">The red palm weevil is considered one of the most destructive pests in the world. This is particularly the case in Tunisia where <span class="ital">Rhynchophorus ferrugineus</span> has destroyed the landscaping of the Tunis area. In this thesis, I tested the effectiveness of different control methods for this species. A rearing of the red palm weevil was carried out to study the morphology and biology of the pest and to carry out tests in laboratory and semi-natural conditions. The results outlined that larvae are the most damaging stage and the last larval stage weigh 330 times more than the L1. Early detection of the imaginal population with the trapping method is necessary before the application of control methods. The application of emamectin benzoate by endotherapy is effective in the control of <span class="ital">R. ferrugineus</span> but must be part of an integrated pest management approach that includes mass trapping systems. The results of the comparison of two types of Picusan® and classic red traps in Italy and Tunisia revealed the effectiveness of Picusan® traps and that the captured females are 2.8 times higher than the number of males. A mass trapping system, using Picusan® traps and a monthly application of chlorpyrifos ethyl sprays and an injection of emamectin benzoate every 6 months was effective in reducing damage to ornamental palms in the infested regions. In this thesis, I studied the migration and the persistence of the main active substances used in Tunisia to control <span class="ital">R. ferrugineus</span>. Emamectin benzoate is the most persistent active substance since it was detected 5 months after injection. Thiamethoxam seems to be the least effective active ingredient. This work has also determined the toxicity on humans and the environment of the main insecticides used for chemical control against <span class="ital">R. ferrugineus</span>. Finally, the use of geographic information system (GIS) allowed us to manage the control of<span class="ital"> R. ferrugineus</span> and provided useful information to stop the spread of the red palm weevil.</p>
  
  
  
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="retrait1 Style4"><strong>Belaam-Kort, Imen, 2020. Study of thrips (Thysanoptera) in citrus orchards in Tunisia towards implementation of a rational management strategy against harmful species. Doctorate Thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia.</strong> <span class="ital">(Public Defense: 25 June 2020).</span></p>
  
  
  
  <p align="justify" class="Style4 retrait1">In Tunisia, although the damage caused by thrips has increased in recent years, the status of this insect in Tunisian citrus orchards remains unknown. This work focused on the inventory and abundance of citrus thrips, the population dynamics of the principal species and their damage on fruits, the study of the factors of thrips regulation and the proposal of the elements of a strategy of rational management of these insects. The study was conducted from 2015 to 2017 in 101 citrus orchards located in Bizerte, Cap-Bon and Mornag and a regular monitoring was carried out during 3 years in 4 orchards including two in Mornag and two in Bizerte. In total, 21 species of thrips have been identified of which 3 were dominant on citrus: <span class="ital">Frankliniella occidentalis, Pezothrips kellyanus</span> and <span class="ital">Thrips</span> <span class="ital">major</span> with respectively 65%, 24.52% and 10% of collected thrips. These thrips were been found on other plants close to citrus fruits, in particular <span class="ital">Jasminum officinalis</span> for <span class="ital">P. kellyanus</span> and <span class="ital">Diplotaxis erucoides</span> for <span class="ital">F. occidentalis</span>, suggesting a possible role of these plants in their life cycle. The highest densities of larvae and adults of <span class="ital">F. occidentalis</span> and <span class="ital">P. kellyanus</span> were recorded in the spring, at flowering and petal fall showing one generation per year. Thrips damage on all fruit types averaged 20% for all citrus species and orange varieties. Bergamot and lemon were the most susceptible to <span class="ital">P. kellyanus</span> species causing silver rings, while Maltese and Navel oranges were more affected by marbling due to <span class="ital">F. occidentalis</span>. With respect to the study of natural enemies, soil samples revealed that the most abundant predatory mite was Parasitus americanus reaching 43.44% of the total predatory mites, followed by Stratiolaelaps scimitus, Pachylaelaps imitans and Odontoscirus sp. High population densities of <span class="ital">P. americanus</span> and <span class="ital">S. scimitus</span> in the soil were directly correlated with a decrease in thrips abundance and fruit damage hence the idea of stimulating them by adding manure. This manure application had a positive effect on the predatory mite population, in particular for <span class="ital">P. americanus</span>, <span class="ital">S. scimitus</span> and <span class="ital">Machrocheles</span> sp. species; and thus, has affected the thrips population in the soil and probably resulted in reducing citrus thrips damage. As follows, to manage citrus thrips, it is recommended to add fresh bovine manure at a rate of 20-25 kg/tree during April in order to reinforce predatory mites in the soil, having a potential regulator of thrips. As treatments of the soil with toxic products should also be avoided in order to preserve this useful soil. It is also necessary to monitor the population level of thrips during flowering-petal fall. If the number of individuals is 1 to 3 per 10 flowers, treatment with spinosad or terpenoid at doses of 40 ml/hl and 0,5 liter/hl respectively is recommended; the efficacy of these products have been tested in our study. In order to prevent thrips from spreading, chemical interventions against other citrus pests must be rationalized in favor of alternative methods as part of an integrated management strategy.</p>
  <hr style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Ben Khedher, Hassib. 2020. Faunistic and systematic studies on Tunisian species of Crabronidae (Insecta: Hymenoptera). Doctorate Thesis in Plant Protection, Faculty of Agriculture, Ataturk University, Erzurum, Turkey, 254 pp. </strong><span class="ital">(Public Defense: 9 July 2020).</span></p>
  <p align="justify" class="Style4 retrait1">Purpose: This study is a faunistic and systematic study conducted in 2017-2019 in order to determine Crabronidae species in Tunisia.</p>
  <p align="justify" class="Style4 retrait1">Method: Crabronidae species were collected from different localities of Tunisia and identified to species or subspecies level. For identified species, genera, tribus and subfamilies different keys of identification were established. Morphological characters of identified species having taxonomic and systematic importance were described and illustrated by digital photographs. Synonymy, geographical distribution in Tunisia and in the world of each determined species and other information about the species were given.</p>
  <p align="justify" class="Style4 retrait1">Findings: As a result of this research, seven species of two genera belonging to Astatinae subfamily; 18 species of nine genera belonging to Bembicinae subfamily; 59 species and subspecies of 16 genera belonging to Crabroninae subfamily; five species of three genera belonging to Pemphredoninae subfamily and 31 species and subspecies of four genera belonging to subfamily Philanthinae are identified. In total, 120 species and subspecies belonging to 34 genera of Crabronidae family are recorded. Among them, two genera <span class="ital">Psammaecius</span> Lepeletier 1832 and <span class="ital">Philanthinus</span> de Beaumont 1949 and 30 species and subspecies were newly recorded for Tunisia.</p>
  <p align="justify" class="Style4 retrait1">Results: In this study, Crabronidae species were determined in Tunisia, some information about their distribution and ecology were collected and biological richness of the country was revealed.</p>
  <hr style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4">&nbsp;</p>
  <p align="justify" class="Style4 retrait1">&nbsp;</p>
  <p align="justify" class="Style4 retrait1">&nbsp;</p>
  </p>
  <p>&nbsp; </p>
  <p>&nbsp; </p>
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
