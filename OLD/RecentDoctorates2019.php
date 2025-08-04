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
    <a href="/SiteWeb/CurrentIssue/TJPP14_1/TJPP14-1.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP14_1/coverPage14_1.png" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>
	<span class="Style16">- Last Issue - </span> <br>
    <a href="/SiteWeb/PreviousIssues/TJPP13-2/TJPP13-2.pdf" target="_blank"><img src="/SiteWeb/PreviousIssues/TJPP13-2/coverPage13-2-2018.jpg" width="100" height="141" border="0"></a>	<br>
	<br>
	<br>	
	<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0">	<br>
	<br>
	<br>
    <span class="Style12"> Last update : July 2019            </span>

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
  <p align="center"><span class="Style04"><strong><em>Recent Doctorate Theses in Plant Protection (2018/19)</em></strong><br>
  </span></p>
  <p align="center">&nbsp;</p>
  <p>
  
  <p align="justify" class="Style4 retrait1"> 
   <strong>Ilhem, Selmi. 2018. Identification, molecular characterization and study of transmission of viruses associated with rugose wood disease of grapevine in Tunisia. Doctorate Thesis in Agronomic Sciences (Plant Pathology), INAT, University of Carthage, Tunis, Tunisia, 126 pp.</strong> <span class="ital">(Public Defense: 03 August 2018)</span></span></p>
  
  
  <p align="justify" class="Style4 retrait1"> 
 Grapevine virus A (GVA), Grapevine virus B (GVB), Grapevine virus D (GVD), Grapevine virus E (GVE), Grapevine virus F (GVF) and Grapevine rupestris stem pitiing-associated virus (GRSPaV) are associated with Rugose wood disease (RW); one of the most important grapevine diseases worldwide. To study the prevalence of RW in Tunisia, the genetic diversity of GRSPaV, GVA and GVD and possible transmission of GVA and GVD by mealybug Planococcus ficus, surveys were conducted in the main Tunisian grapevine growing areas. A total of 487 vines were collected from autochthonous, spontaneous, table and wine grapes, and rootstocks. All samples were analyzed by RT-PCR to test the presence of RW-associated viruses using specific primers. Molecular analysis showed that 77.8% of the tested samples were infected with at least one virus. GRSPaV was the most widespread virus (51.3%), followed by GVA (42.1%), GVD (26.7%), GVF (19.3%), GVB (14.8%) and finally GVE (5.9%). According to grapevines typology, wine grapes were the most infected (93.9%) vines, followed by table grapes (87.8%) and rootstocks (75.0%). Autochthonous grapevine varieties and spontaneous grapes were relatively less infected showing infection rates of about 65.9% and 63.1%, respectively. The study of genetic diversity of GVA, GVD and GRSPaV using sequencing and phylogenetic analysis showed large sequence variability among Tunisian isolates. GRSPaV isolates were separated in seven phylogenetic groups, of which two are new putative. GVA and GVD isolates were grouped in three (I, III and IV) and four (I, II, III and V) phylogenetic groups, respectively. Results obtained in this work showed that P. ficus is able to acquire and transmit Tunisian GVA and GVD under experimental conditions. 
   </p>
  <p align="justify" class="Style4 retrait1"> The etiological and epidemiological study of viruses associated with rugose wood disease in Tunisian vineyards provided results which are reported for the first time.
  </p>
  <p align="justify" class="Style4 retrait1">Otherwise, the present thesis provides for the first time the prevalence of RW-associated viruses in autochthonous and spontaneous grapevines and rootstocks, the first report on the presence of GVE and GVF in Tunisian vineyards, the first information about genetic diversity of some viruses associated with RW and the first report of a natural vector of GVD.
     
</p>
  <p align="justify" class="Style4 retrait1">&nbsp;</p>
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1"> 
  <strong>Mannai, Sabrine. 2018. The decline of apple and peach seedlings in nurseries: Diagnosis, morphological and molecular characterization of causal agents and management methods. Doctorate Thesis in Agronomic Sciences (Plant Protection and Environment), ISA Chott-Mariem, University of Sousse, Chott-Mariem, Tunisia, 226 pp. </strong><span class="ital">(Public Defense: 31 December 2018)
    </span> </span></p>
  
  
  
  <p align="justify" class="Style4 retrait1"> 
 <span class="Style4 retrait1">The diagnosis made in Tunisian apple and peach tree nurseries showed the presence of decline symptoms. Morphological and molecular characterization allowed to identify five Fusarium species (F. oxysporum, F. solani, F. equiseti, F. proliferatum and F. chlamydosporum) and four species of Pythiaceae (Pythium ultimum, Phytopythium mercuriale, Phytopythium helicoides and Phytophthora citrophthora). The results showed that the percentages of isolation of different species are not related to the vigor index. The sequences have been deposited in the GenBank. The pathogenicity tests on apple seedlings showed that the most virulent species were those of the genera Pythium and Phytopythium and that most isolates of F. oxysporum and F. solani were non-pathogenic. On peach seedlings, pathogenesis tests revealed that P. citrophthora and P. ultimum are pathogenic on both Carnival and Royal glory varieties and that the Carnival variety is the most sensitive. Similarly, F. oxysporum and F. solani were virulent on the Garnem rootstock and the two peach varieties used. The evaluation of the MM106 rootstock response has shown that it is susceptible to the identified pathogens. In contrast, the Garnem peach rootstock was resistant to the majority of P. citrophthora, P. mercuriale and P. ultimum isolates and susceptible to isolates of F. solani and F. oxysporum. The study of the seasonal variation of the population of Fusarium spp. showed a positive significant correlation of the Fusarium population with the temperature and a negative significant correlation with the relative humidity in four prospected nurseries in different regions. For the physicochemical characteristics of the soil, the total population of Pythiaceae is positively correlated with silt content and soil pH and negatively with nitrogen content. The population of P. ultimum is negatively and significantly correlated with silt and clay content as well as electrical conductivity and positively significantly with sand, organic matter and organic carbon content. The P. mercuriale population is significantly negatively correlated with pH, silt and clay content of the soil.  The in vitro test of different doses of the active ingredient of different fungicides showed a variation in efficacy depending to the dose, the chemical product and the pathogen. Indeed, fosetyl-Al, hymexazol and chinosol were the most effective in vitro on all species. In vivo, the fosetyl-Al and Metalaxyl-M reduced significantly the root browning in peach seedlings inoculated with P. ultimum and F. oxysporum. The in-vitro and in vivo study of some antagonistic fungi, isolated from the rhizosphere of apple and peach plants from surveyed nurseries, against Pythiaceae and Fusarium, revealed that among the means of control biological, Trichoderma spp., Aspergillus spp. as well as Bacillus spp., appear effective against some causal agents. Similarly, the use of composts and their extracts has shown their effectiveness in vitro as well as in vivo. Indeed, their effectiveness varies according to the pathogenic species studied. They stimulated plant growth and reduced the severity of the symptoms induced by the majority of pathogens. Regarding the test of two plants Raphanus raphanistrum and Asphodelus microcephalus extracts, in-vitro, it has been found that the aqueous extract is more effective than the methanolic extract. Indeed, the aqueous extracts of the two plants totally inhibited the mycelial growth of different pathogens. This study also proved that there is an interaction between the extract used and the treatment for the majority of the tests on the parameters of the severity of the symptoms as well as the growth of the plants. The application of R. raphanistrum 8 weeks before inoculation is more effective than treatment before one week. On the other hand, the efficacy of different parts of A. microcephalus varies between the different pathogens tested. The study of the chemical composition of R. raphanistrum and its correlation with the efficiency showed that unsaturated hydrocarbons could be responsible to the antifungal activities in synergy with carboxylic acids against F. oxysporum, in synergy with esters, amines, ketones and dimethylsulfoxides and in antagonism with nitriles against F. solani, in synergy with alcohols, ethers and amides against P. ultimum. The esters could be responsible for the inhibition activity of P. mercuriale in synergy with saturated hydrocarbons, dimethylsulfoxides and amines and antagonism with carboxylic acids and ethers.</span>  

  </p>
  
  
  
  <hr style="color:#ccc; width:50%;">

  <p align="justify" class="Style4 retrait1">
<strong>Ammar, Nawaim. 2019. Effects of Sargassum vulgare (C. Agardh, 1820) aqueous and organic extracts against Fusarium spp. and Pythium aphanidermatum the agents of potato tubers’ rots. Doctorate Thesis in Biological Sciences, Faculty of Sciences of Bizerte, University of Carthage, Tunisia, 181 pp.</strong><span class="ital"> (Public Defense: 10 April 2019)
  </span></span></p>
  
  
  
  <p align="justify" class="Style4 retrait1"> 
Extracts from the brown alga of Sargassum vulgare have been exploited as a potential source of bioactive compounds against agents involved in potato tuber rots. Aqueous and organic extracts of S. vulgare (from four sites) were tested in vitro and in vivo for their antifungal potential against Fusarium sambucinum, F. oxysporum, F. solani (dry rot causal agents) and Pythium aphanidermatum (watery rot causal agent). The antifungal activity noted varied significantly according to the targeted agents, the alga sampling sites (Tunis, Monastir, Mahdia1 and Mahdia2), the nature of the extracts used (aqueous or organic) and the concentrations tested (ranging from 1 to 100 mg/ml). Aqueous and organic extracts of S. vulgare collected from Tunis and Monastir were found to be the most active in vitro against all targeted rot agents.
</p>
  <p align="justify" class="Style4 retrait1">All extracts were also tested as tuber treatments 2 hours prior to their inoculation with rots causal agents. The obtained results showed that rots’ severity, estimated through the external diameter and the mean penetration, was reduced in a variable manner according to pathogen involved in the disease, the alga sampling sites, the types of extracts used and the concentrations tested. Aqueous and organic extracts were also shown to be effective in reducing the severity of rots. Following a double infection with F. sambucinum and F. solani, tubers treated with methanolic extracts of S. vulgare showed a significant reduction by 61% in dry rot severity compared to 3.1-27.1% noted with carbendazim. Thus, compared to this fungicide, the efficiency gain obtained using methanolic extracts of S. vulgare at 50 mg/ml, based on lesion diameter and mean penetration, was estimated at more than 47 and 62%, respectively. It should be noted that these extracts were found to be also active against F. sambucinum, which was shown to be resistant to carbendazim.  
  </p>
  <p align="justify" class="Style4 retrait1">All organic extracts were subjected to a dosing of total polyphenols according to the Folin-Ciocalteau method but only the methanolic extracts (from Tunis, Monastir and Mahdia1) were analyzed by HPLC-DAD where more than 64 components were detected including phenolic acids and flavonoids. Thus, S. vulgare can be exploited for the isolation of compounds active against these rot pathogens and probably other potato-associated fungi. </p>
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
