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
  
<div id="divid9"><br>
<p align="center" class="Style1"><u>- Recent Doctorates -</u></p>
  <p class="Style14">&nbsp;</p>
  <p align="center" class="Style04"><strong><em>Recent Doctorate Theses in Plant Protection (2020/21)</em></strong><br>
  </p>
  <p align="center">&nbsp;</p>
  <p align="justify" class="retrait1 Style4"><strong>Ben Abada, Maha. 2021. New post-harvest control approaches against the date moth Ectomyelois ceratoniae (Zeller, 1839) by micro-encapsulations of essential oils. Doctorate Thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia, 211 pp</strong>. <span class="ital">(Public Defense: 22 November 2021).</span></p>
  <p align="justify" class="Style4 retrait1">Essential oils (EOs) are natural complex mixtures of volatile secondary metabolites. Nowadays, extensive research has been dedicated EOs aiming their use as natural alternatives to synthetic antimicrobial, antioxidants, anti-inflammatories and insecticides. However, EOs exhibited a low water solubility, high volatility, high light and thermal sensitivity that limit their further use. This current study aimed to encapsulate <span class="ital">Rosmarinus officinalis</span> EOs in cage molecules namely Cyclodextrins (CDs) and clays, in order to develop natural systems with potential applications in the postharvest control of the date moth <span class="ital">Ectomyelois ceratoniae</span>. It focused on four main research axes. The first part deals with the study of the chemical composition of rosemary essential oils collected from eight sites in Tunisia, the determination of their chemotypes as well as the evaluation of their fumigant potential. The second part was devoted to the preparation and characterization of CD (β-CD and its derivative HP-β-CD)/ guest (essential oils, and their major compounds: 1,8-cineole, α- pinene and camphor) inclusion complexes both in solution and in solid state. The insecticidal activity of essential oils and their components encapsulated in CDs was evaluated against the fifth instar larvae of <span class="ital">E. ceratoniae</span>. The third part aimed the development of clay / EOs formulations. Four clays were tested, namely smectite, bentonite, chlorite1 and chlorite 2. These formulations were characterized and their larvicidal potential by fumigation was evaluated. The last part was devoted to the evaluation of the effect of the fumigation with rosemary EOs and formulations on the physicochemical and organoleptic properties of treated dates. Results showed that CDs as well as clays could successfully encapsulate the essential oils, reduce their volatility, enhance their solubility and photo-stability and generate controlled release systems. In addition, the encapsulation maintained the insecticidal properties of EOs. On the other hand, this study showed that the fumigation of dates using encapsulated EOs in the CD or in clay preserves their organoleptic quality and improves their nutritional value and their physicochemical properties. This study suggests that the encapsulated EOs can be used in an IPM approach against pests of the stored dates.</p>
 <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Ayed, Fakher, 2022. Biological characterization of Sclerotium rolfsii and search for active biomolecules from various composts and their associated microorganisms. Doctorate Thesis in Agronomic Sciences (Phytiatry), INAT, University of Carthage, Tunis, Tunisia, 315 pp. </strong> <span class="ital">(Public Defense: 14 July 2022).</span></p>
  <p align="justify" class="Style4 retrait1">Following the emergence of stem and root rot disease induced by <span class="ital">Sclerotium rolfsii</span> on various crops, a biological characterization was carried out for some isolates collected. The study showed that 30°C is the most optimal temperature for pathogen mycelial growth whereas those comprised between 25 and 35°C corresponded more to the optima of production and germination of sclerotia. The pH values ranging between 6 and 7 were favorable for mycelial growth while mycelial biomass and production of sclerotia were highest between pH 4 and 7. Aeration is favorable to the production of sclerotia without any effect on their germination. Pathogen mycelial growth is optimal on Oat Meal Agar medium and moderate on Czapek-Dox, Malt Yeast Extract Agar, Yeast Dextrose Agar and Potato Dextrose Agar media that are more favorable to the production of sclerotia as Water Agar. As for the effects of the osmotic potential, the mycelial growth of the fungus and the production of sclerotia are optimum between -0,1 and -1,9 MPa and at -0,1 and/or at -1,1 MPa, respectively. Ammonium chloride is the nitrogen source the most favorable for mycelial growth whereas potassium nitrate and sodium nitrate have more favorized the production of sclerotia. Concerning their effects on the germination of sclerotia, L-arginine, ammonium chloride and L-asparagine had favored more this process. The study also showed that D-mannitol, maltose and D-glucose are the carbon sources the most appropriate for <span class="ital">S. rolfsii</span> growth and survival. Aiming to search for sustainable and efficient alternatives to control this fungus, five proportions of organic wastes were placed into piles in open conditions and followed all over the composting process that lasted eight months. Some physico-chemical, microbiological and phytotoxicity analyses were used for the determination of the maturation and the stability of the composts studied before their valorization for tomato production and the management of the target disease. Firstly, these composts and their extracts were evaluated for their antifungal activity against <span class="ital">S. rolfsii</span> using two confrontation techniques. At the end of this screening, the extract of the compost C4 was found to be the more active against pathogen mycelial growth and the germination of sclerotia. Tested as tomato cv. Rio Grande plants treatment, the majority of composts tested and their extracts, excepting C1, had limited stem rot severity (mainly C3 and C4 and their extracts) and had improved the growth of plants (C2, C3 and C4 and their extracts). The physico-chemical and microbiological characteristics of the selected composts and their richness in secondary metabolites seem to be involved directly and/or indirectly in disease suppression and plant growth biostimulation. Seventeen culturable actinobacterial isolates, issued from the most active composts (C3 and C4), were selected and screened for their suppressive and biostimulating potentials. The first screening, carried out in nursery, allowed the selection of 11 non phytopathogenic isolates active against the fungus. Five isolates had limited pathogen mycelial growth by more than 78% and the presence of bioactive secondary metabolites was confirmed through the test of the antifungal activity of their culture filtrates (20% v/v). Tomato plants treated with actinobacterial suspensions and culture filtrates of the selected isolates showed a decrease in disease severity compared to inoculated and untreated control where the isolates A5-3, A2-4, A3-4, A4-4 and A5-4 were found to be the most active in suppressing disease and in promoting plant growth. The 16S rRNA gene sequencing from these isolates revealed their affiliation to three genera i.e. <span class="ital">Streptomyces</span>, <span class="ital">Micromonospora</span> and <span class="ital">Saccharomonospora</span>. Results concerning the secondary metabolites involved in the plant growth stimulation showed that all isolates are able to produce the indole-3-acetic acid (AIA). The phosphate solubilization potential was confirmed for <span class="ital">Streptomyces</span> sp. A5-3, S. palmae A5-4, and <span class="ital">Streptomyces</span> sp. A4-4, respectively, that also showed an important capacity to solubilize zinc. <span class="ital">Streptomyces</span> sp. A3-4, S. <span class="ital">palmae</span> A5-4, and <span class="ital">Micromonospora</span> sp. A3-3 are shown able to fix nitrogen. As for mechanisms involved in S. rolfsii suppression, siderophores production was demonstrated for <span class="ital">Saccharomonospora</span> <span class="ital">cyanea</span> A2-4 and <span class="ital">Streptomyces</span> sp. A4-4, the production of hydrocyanic acid was confirmed for A4-3, A5-3, A1-4, A4-4 and A6-4 isolates. Concerning the enzymatic activities, all isolates, excepting <span class="ital">S. cyanea</span> A2-4 and A8-3, showed positive chitinase activity, <span class="ital">Streptomyces</span> sp. A5-3 and<span class="ital"> S.</span> <span class="ital">palmae</span> A5-4 exhibited important proteolytic and lipolytic activities, and <span class="ital">Streptomyces</span> sp. A5-3 showed the highest amylase and pectinase production potential as compared to the other target isolates.</p>
  <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p>
  
  <p align="justify" class="retrait1 Style4"><strong>Elbekkay, Mokhtar, 2022. Diversity, selection and agronomic value of local Cucurbitaceae cultivars collected from the oases in Southern Tunisia. Thesis in Biological Sciences. Center of Biotechnology of Borj Cedria & University of Tunis ElManar, Tunisia, 141 pp. </strong><span class="ital">(Public Defense: 15 July 2022). </span></span></p>
  <p align="justify" class="Style4 retrait1">The oases in Tunisia are characterized by varied plant diversity subject to several agronomic, socio-economic and environmental constraints. As a result, they suffer from a loss of agrobiodiversity, which continues to accelerate, particularly for species of the Cucurbitaceae family which it represent one of the pillars of the oases cropping systems. Therefore, the exploration, preservation and enhancement of the oases phytogenetic resources is essential to guarantee the sustainability of these agrosystems. Thus, the objectives of the thesis work are (i) the evaluation of the diversity of vegetables species in the oases agrosystems and the collection for the ex-situ preservation of local cucurbits cultivars, (ii) the study of the genetic diversity and evaluation of agronomic potential and resistance to certain fungal and viral diseases in local cultivars of watermelon and melon.  </p>
<p align="justify" class="Style4 retrait1">The study of the diversity of vegetables species in the oases of Nefzaoua (Kébili) showed that 18 species of them have been identified, of which the Cucurbitaceae family represents 22% with the highest average specific cover of 202.89 m²/ha. Species richness, average recovery and Shannon Weaver index of vegetable crops are higher in modern private oases, compared to modern public oases and old oases, which is attributable to the availability of water. The old oases shelter the highest number of local cultivars of cucurbits, which shows their interest in the in-situ conservation of the local genetic heritage of these vegetable species. Thus, 261 cucurbit cultivars belonging to the melon, watermelon and squash species were collected, morphologically characterized and multiplied ex-situ in the IRA experimental plots. The study of the diversity of height local cultivars and two varieties Sugar Baby and Giza of watermelon was based on 15 morphological traits, which describe 67.85% of the total variability. The local cultivars are characterized by their precocity and their high average fruit weight compared to the controls. The genetic diversity of local cultivars and commercial varieties of watermelon was assessed using nine RAPD markers that showed a polymorphism rate of 98.4%. Principal coordinate analysis (PCoA) along the first three axes, which sum up 94.9% of the total variability, indicates a clear separation between commercial varieties and local cultivars, reflecting the genetic specificity of local biological resources. The study of correlations showed that seed weight and pericarp thickness are positively correlated with the geographical origin of local watermelon cultivars, and seed weight and fruit acidity are positively correlated with some RAPD molecular markers.
</p> 
 <p align="justify" class="Style4 retrait1">The study of the diversity of 22 local cultivars of melon based on 32 morphological traits showed that the local cultivars of the South differ from the commercial variety Ananas. Indeed, the local cultivars of the South are characterized by their earliness with fruits of larger size and low sugar content. The genetic diversity of melon cultivars, assessed using four RAPD markers, showed a polymorphism rate about 95%. The PCA analysis according to the first three axes (54.7% of the total variability) indicates a clear separation between the Ananas variety and the local cultivars. Correlations between distance matrices of morphological data and RAPD molecular data showed that the fruit length, fruit diameter, size of pistil scar and maximum thickness of flesh were significantly correlated with several RAPD markers.
</p> 
 <p align="justify" class="Style4 retrait1">The evaluation of resistance to seven viruses (CMV, ZYMV, WMV, PRSV, MWMV, MNSV and TolCNDV) and two pathogenic fungi <span class="ital">Fusarium oxysporum</span> f. sp. <span class="ital">melonis</span> (FOM) and <span class="ital">Podosphaera xanthii</span> (powdery mildew) showed that the local cultivars of melon, watermelon and squash present sources of resistance for different viral and fungal strains to which the studied commercial varieties are sensitive. In melon, 19 cultivars presented a source of resistance to the MNSV-Ved virus and two cultivars to WMV-FR, in watermelon the cultivars P35 and P55 have a source of resistance to the MWMV virus and in squash a resistance to 5 viruses WMV-FR, PRSV-E2, MNSV-Ved, CMV-14, MWMV was observed in cultivar C65. The local melon cultivars from the South are susceptible to all five strains of powdery mildew. However, the northern local cultivars M120 and M122 showed resistance to strains Sm3 and 00Sm39 and the commercial variety Jaune Canari showed resistance to strains Sm3, S87-7 and 00Sm39. For resistance to FOM, five local melon cultivars presented resistance to race 1 while all the cultivars tested were susceptible to race 2.
</p> 
 <p align="justify" class="Style4 retrait1">The results of this thesis present a real practical impact through the creation and characterization of a local collection of three species of cucurbits which will be the starting point for the development of a selection and improvement program of cucurbits species in Tunisia.
</p> 
  <hr align="center" style="color:#ccc; width:50%;">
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
