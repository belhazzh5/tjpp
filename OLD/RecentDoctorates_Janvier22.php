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
<a href="/SiteWeb/CurrentIssue/TJPP16-1/TJPP16-1.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP16-1/coverPage16-1.png" width="100" height="141" border="0"></a> <br>
<br>
<br>
<span class="Style16">- Last Issue - </span> <br> 
<a href="/SiteWeb/CurrentIssue/TJPP15_2/TJPP15-2.pdf" target="_blank"><img src="/SiteWeb/CurrentIssue/TJPP15_2/coverPage15_2.png" width="100" height="141" border="0"></a> <br> 
<br>
<br> 
<img src="SiteWeb/AutreSigleTJPPv1.jpg" width="100" height="141" border="0"> <br>
<br>
<br>
<span class="Style12"> Last update : August 2021 </span>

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
  <p align="justify" class="retrait1 Style4"><strong>Kaddes, Amine, 2020. The fungicidal effect of new volatile molecules produced during the interaction between barley and root rot disease. Doctorate Thesis in Agronomic Sciences (Phytopathology), Gembloux AgroBio-Tech, University of Liege, Gembloux, Belgium, 119pp.</strong><span class="ital">(Public Defense: 16 December 2020).</span></p>
  <p align="justify" class="Style4 retrait1">In the continuity of a preliminary demonstration of the antifungal effect of a bouquet of volatile organic compounds (VOCs) emitted by the roots of barley subjected to fungal attack, VOCability project aimed to assess the effect of these VOCs on pathogenic fungi in the rhizosphere.</p>
 <p align="justify" class="Style4 retrait1">The first part of this project concerned the selection of volatile organic compounds (VOCs) having an inhibitory effect on the mycelial growth of two common barley pathogens: <span class="ital">Fusarium culmorum</span> and <span class="ital">Cochliobolus sativus</span>. These two pathogens are responsible of cereal root rot. Our work has shown that two esters organic (Methylpropionate -MP and Methylacrylate -MA) had potential interesting antifungal by significantly reducing in vitro the development of both fungi by more than 90%. In the same context, both esters also inhibited spore germination by more than 40% for both pathogens.</p>
 <p align="justify" class="Style4 retrait1">In the second part of the project, MA and MP activity was tested in vitro on a range of five other fungal pathogens and two pectobacteria. Inhibitory activity was found on all these pathogens and ranged from 21% to more than 95% for fungi. It ranged from 10% to 80% for pectobacteria. This subsequently led us to study the effect of MA and MP, <span class="ital">in vivo</span>, on infected barley seeds the results showed that 93% of the seedlings did not show symptoms during growth.</p>
 <p align="justify" class="Style4 retrait1">In order to better characterize the effect of MA and MP on pathogens, the modes of action were partially studied during additional tests. Initially, the tests put evidence of a specific action (fungicide or fungistatic) depending on the concentrations of two molecules. Secondly, the study of the intracellular K+ ion flow of the spores showed an increased membrane permeability of pathogens following application of both molecules.</p>
 <p align="justify" class="Style4 retrait1">In view of all the results obtained, the application of the two molecules MA and MP could prove to be promising in the biological control of barley bioaggressors.</p>

  <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Assadi, Besma, 2021. Study of the dynamics of Bemisiatabaci biotypes in agrosystems in southern Tunisia, possibilities of their control by entomopathogenic organisms. Doctorate Thesis in Biological Sciences (Entomology). Faculty of Sciences of Gabes, University of Gabes, Gabes, Tunisia, 191 pp.</strong> <span class="ital">(Public Defense: 25 March 2021).</span></p>
  <p align="justify" class="Style4 retrait1">The molecular characterization of the different populations of <span class="ital">Bemisiatabaci</span> associated with heated greenhouse crops in southern Tunisia, showed the presence of three biotypes: biotype “B”, biotype “Q” and a biotype that is neither “B” nor “Q” it has been given the biotype name “no B/Q”. Biotype “B” is the most abundant, representing 67.02% of the samples analyzed, followed by biotype “Q” representing 20.21%, and then “No (B/Q)” with 12.76%. In the Gabes region, the Sokra site is distinguished by the presence of biotype “No (B/Q)”., in total absence of biotype “Q”. The Limagues site in Kebeli region is distinguished by the coexistence of the three biotypes. In Tozeur,when the three biotypes coexist, the dominant biotype “B” is found, however, when the two biotypes “B” and “Q” are present, it is the biotype “Q” that dominates. Biotype “B” dominates most crops grown. The biotype «Q» is mainly present on Lantana camara and is found for the first time in Tunisia on vegetable crops under greenhouses with a lower frequency.</p>
  <p align="justify" class="Style4 retrait1">The study of interactions between endosymbiont bacteria and different biotypes of <span class="ital">B.
tabaci</span>, has shown the presence of four bacterial strains namely: <span class="ital">Wolbachia</span>,
<span class="ital">Hamiltonella</span>, <span class="ital">Rickettsia</span> and <span class="ital">Fritschea</span>. These bacteria are associated with all biotypes, either
solitary or combined, two, three, and sometimes four.</p>
 <p align="justify" class="Style4 retrait1">The effect of native <span class="ital">Nesidiocoris tenuis</span> on <span class="ital">B. tabaci</span> alone reduces the population of <span class="ital">B. tabaci</span> to 94.59% of larvae and 92.77% of adults. Microbiological control of this same pest with mycoinsecticides based on the entomopathogenic fungi <span class="ital">Beauveria bassiana</span> and <span class="ital">Lecanicilliummuscarium</span> considerably reduces the populations of <span class="ital">B. tabaci</span>.</p>
  <p></p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p>
  
  <p align="justify" class="retrait1 Style4"><strong>Hammami, Sonia, 2021. Population dynamic of the Lepidopteran defoliators of the Kermes oak (Quercus coccifera) in Northern Tunisia. Faculty of Sciences of Bizerte, University of Carthage, Tunis, Tunisia, 145 pp.</strong><span class="ital"> (Public Defense: 30 March 2021).</span></p>
  
  
  <p align="justify" class="Style4 retrait1">In Tunisia, the oak forests are attacked permanently and episodically by many lepidoptera defoliators. <span class="ital">Orgyiatrigotephras</span>, <span class="ital">Acrobasisconsociella</span>, <span class="ital">Phyllonoryctermessaniella</span>, <span class="ital">Acrosercopsbrongniardella</span> and <span class="ital">twoPammenespp</span>. are the main defoliators of kermes oak. The study was conducted in two regions of Tunisia (Sejnane in the north-west and Jebel Abderrahmane in the north-east) during a 7 study years (from 2013 to 2019). The infestation of the kermes oak by <span class="ital">O. trigotephras</span> was important in Jebel Abderrahmane mainly in Delhiza (outbreak site) and Dam Ziatine in Sejnane. From 2016 until 2019 infestation was low. Infestation by <span class="ital">A. consociella</span> and <span class="ital">P. messionella</span> were highest in Dam Zatine and Beni Oulid (outbreak site) during the seven study years. The leafminer<span class="ital">A. brongniardella</span> was only observed in 2017 in Sejnane with a low rate. The two species of <span class="ital">Pammene</span> spp. were observed only in 2018 and 2019 with low rates of infestation. The ecological indexes varied between regions and years. Results showed that Delhiza, in Jebel Abderrahmane is the most diverse. The study of the performance of<span class="ital"> O. trigotephras</span>, <span class="ital">A. consociella</span> and <span class="ital">P. messionella</span> showed two types of mortalities of the differentsecophases of the insect: natural mortality and mortality caused by parasitoids that varied between regions, years and larval sstages. All parasitoids were collected from eggs, larvae and pupae in the laboratory. Two orders of parasitoids (Hymenoptera and Diptera) were determined. A total of 32 parasitoids were identified for the three insects with 28 Hymenoptera and 4 Diptera for <span class="ital">O. trigotephras</span> ; 7 species and 5 genera (2 oophagous parasitoids, 9 larval parasitoids and 3 nymphal parasitoids) reported for the first time in Tunisia. Concerning<span class="ital"> A. consociella</span>, a total of 12 Hymenoptera and Diptera divided into 9 species and 5 genera (1 oophagous, 11 larval and 2 pupal parasitoids) also reported for the first time in Tunisia. For <span class="ital">P. messionella</span>, a total of 4 Hymenoptera parasitoids belonging to 2 genera and 2 species (3 larval parasitoids and 1 pre-pupal parasitoid) reported for the first time in Tunisia. The morphological identification of the Diptera has been completed by the molecular identification whose nucleotide sequences have been deposited in the Gen-Bank. For the 3 species of Lepidoptera, a larval parasitoid <span class="ital">Apantelessp</span>. is in common. Two species of parasitoids in common between <span class="ital">O. trigotephras</span> and <span class="ital">A. consociella</span>, the larval parasitoid, <span class="ital">Apanteleslongicauda</span>and the pupal parasitoid,<span class="ital">Pimplarufipes</span>.</p>
</p>
  <hr align="center" style="color:#ccc; width:50%;">
  <p align="justify" class="retrait1 Style4"><strong>Kthiri, Zayneb, 2021. Biostimulant effect of the beneficial fungi Trichoderma harzianum and the yeast Meyerozymaguilliermondii on plant growth promotion and defense response through application by seed coating and root feeding. Doctorate Thesis in Agronomic Sciences (Plant Production Sciences), INAT, University of Carthage, Tunis, Tunisia, 160 pp. </strong><span class="ital">(Public Defense: 27 Mai 2021).</span></span></p>
    
  
  <p align="justify" class="Style4 retrait1">The use of biostimulants is among the novel integrated approaches of plant protection through the increase of crop tolerance to multiple biotic and abiotic stresses. <span class="ital">Fusarium</span> are considered as the major causal agents of diseases that cause significant yield losses on several crops, for which <span class="ital">Trichoderma</span> strains were known to be an effective biocontrol agent. In this context, we evaluated the potential of coating durum wheat seeds with local strains of <span class="ital">Trichoderma</span> and a novel yeast <span class="ital">M. guilliermondii</span>, in parallel to two references products based on Trichoderma, on seed germination, seedling growth, and plant defense response against the pathogen <span class="ital">Fusarium culmorum</span>. Under controlled conditions, the seed coating <span class="ital">T. harzianum</span>S.INAT reduced the disease incidence by 50% than the control. To better understand the activity of SINAT, the analysis of sampled leaves revealed that plants arising from seeds coated with this fungus induced wheat defense mechanisms. The activities of peroxidase (POX), glucanase (GLU), chitinase (CHI) as well as phenolic compounds were highly enhanced since the beginning compared to reference. Furthermore, <span class="ital">M. guilliermondii</span> showed a capacity to promote plant growth and induce the photosynthesis process associated with higher nitrogen balance index (NBI) and lower flavonols and anthocyanins in infected conditions, rather than the absence of pathogen. At 21 days post infection with F. culmorum, <span class="ital">M. guilliermondii</span> was found to reduce the disease incidence and severity, with lower rates reaching up to 30%, as well as to alleviate the disease damaging impact on photosynthesis and plant growth. This was associated with lower ABA, flavonols and anthocyanins, compared to infected control. Since, the efficiency of the beneficial microorganisms depends on the plant host response; we tested the efficiency of this novel beneficial yeast as plant biostimulant through root feeding on another plant model as tomato.  Obtained results indicate that <span class="ital">M. guilliermondii</span> reduced the Fusarium wilt symptoms on tomatoes through the participation of the defense enzymes (POX, GLU and CHI) which are commonly involved in the host protection against fungal diseases.  In addition, transcript analysis of sampled leaves from treated plants showed higher expression of CHI, GLU genes compared to control through qRT-PCR analysis. In order to evaluate the real efficiency of these both beneficial microorganisms and their potential once applied in combination, they were tested by seed coating of wheat in field conditions. When challenged with <span class="ital">Fusarium</span> head blight, both treatments reduced the pathogen impacts through increasing spikes/m2, grain yield and Cgrain content, in parallel to decreasing δ13Cgrain and δ15Ngrain while an increase in δ13Cleaf. These finding have clearly demonstrated that coating wheat seeds with either <span class="ital">Trichoderma</span> and/or <span class="ital">M. guilliermondii</span> affects all stages of plant development recorded from seed germination until harvest and emphasizes their involvement by acting on plant physiology as well as plant defense mechanisms leading to reduction of both abiotic and biotic stress and could therefore an alternative to face climate change consequences.</p>
  <span class="Style4 retrait1">
  <hr style="color:#ccc; width:50%;">
  </span>
  <p align="justify" class="retrait1 Style4"><strong>Mansour-Ajej, Dorra, 2021. Role of Chalcidoidea parasitoids and generalist predators in the biological control of the Citrus Leafminer, PhyllocnistiscitrellaStainton (Lepidoptera: Gracillariidae), in citrusorchards. Thesis in Plant Protection and Environment, Higher Agronomic Institute of Chott-Mariem, University of Sousse, Sousse, Tunisia, 152 pages. </strong><span class="ital">(Public Defense: 14 July 2021).</span></p>
  <p align="justify" class="Style4 retrait1"><span class="ital">Phyllocnistiscitrella</span>Stainton (Lepidoptera: Gracillariidae), commonly known as the citrusleafminer, is a cosmopolitan citrus pest and which threatened young plants within nurseriesand new plantations in the open fields. In this work, the hypothesis that the incidence of <span class="ital">P.citrella</span>and the impact of its natural enemies would have changed over the last decade due tothe dominance of the parasitoid <span class="ital">Citrostichusphyllocnistoides</span>Narayanan (Hymenoptera:Eulophidae) and the greater presence of an important guild of generalist predators, has beenchallenged. More than twenty-five years after the accidental introduction of the citrusleafminer in the countries of the Mediterranean Basin, we aimed to study the populationdynamics of this pest and the identification of the complex of its natural enemies in order toevaluate their effectiveness both in Tunisian and Spanish citrus orchards. Results indicated that a continuous decrease in the incidence of <span class="ital">P. citrella</span>could be attributed to an increase in the mortality caused by natural enemies, mainly due to an increase on predation and host-feeding exerted by ectoparasitoids and by predators with piercing-sucking mouthparts on young instars of <span class="ital">P. citrella</span>. Currently, predation is the most importantmortality factor (resulted in more than 50 % of the mortality caused by natural enemies)followed by parasitism (= oviposition) (> 22.5 %) and host-feeding (18.42 % and 26.5 % inTunisia and Spain, respectively).<span class="ital">C. phyllocnistoides</span>represented the most dominant parasitoid (81.82 % and 97.5 % of totalparasitoids identified in Tunisia and Spain, respectively). While <span class="ital">Semielacherpetiolatu</span>sGirault (Hymenoptera: Eulophidae) disappeared from Spain citrus orchards, it is still presentin Tunisia (9.4 % of total parasitoids identified) and seems to allocate a complementary actionto that of <span class="ital">C. phyllocnistoidese</span>specially when the activity of the latter species is lower (earlierin the season). The indigenous fauna includes the dominant species <span class="ital">Pnigaliopectinicornis</span>L.(2.82 % and 0.83 % of the identified species in Tunisia and Spain, respectively) and<span class="ital">Cirrospilus brevis</span> Zhu, LaSalle and Huang (Hymenoptera: Eulophidae), recovered only twicein the Spanish citrus orchards. We report here on the presence of a new species, CirrospilusingenuusGahan (= <span class="ital">C.</span> <span class="ital">quadristriatus</span>) (Hymenoptera: Eulophidae) (5.96 % of the identifiedspecies), probably introduced spontaneously into Tunisia.Simultaneously with the exclusion of various insecticides and the high selectivity of mostactive substances used, the zoophytophagous<span class="ital">Pilophorusclavatus</span>L. (Hemiptera: Miridae)was detected recently with a large distribution in Spanish citrus orchards. Its density waspositively correlated with predation rates noted on <span class="ital">P. citrella</span>. Our results suggest that <span class="ital">P.clavatusis</span> occupying an important niche for the biological control of the citrus leafminer and highlight the importance of conservation biological control strategies.Furthermore, a rapid and appropriate protocol for PCR (polymerase chain reaction) has been briefly described in order to design <span class="ital">P. citrella</span>species-specific primers and subsequently for the gut-content analyses of field collected predators. The post-ingestion time during which it is possible to detect <span class="ital">P. citrella</span>DNA on the gut of two predators was of 3 hours for <span class="ital">P. clavatus</span>and 9 hours for <span class="ital">Chrysoperlacarnea</span>Stephens (Neuroptera: Chrysopidae), feeding exclusively on one larva of <span class="ital">P. citrella.</span>This information will be necessary for the development of future management strategiesaimed at the conservation and/or for increasing the levels of natural enemies in citrus agroecosystem, supported by the need to organize chemical control against other pests, especiallythe Mediterranean Fruit Fly.</p>
  <p align="justify" class="Style4 retrait1">&nbsp;</p> 
  <span class="Style4 retrait1">
  <hr style="color:#ccc; width:50%;">
  </span><span class="Style4 retrait1">  </span>
  <p align="justify" class="Style4"><strong>Hosni, Taoufik. 2021. Response of some sunflower (<span class="ital">Helianthus annuus L.</span>) accessions to infestation by <span class="ital">Orobanchecumana</span>Wallr.: Genetic diversity and interaction between host plant and parasite. Doctorate Thesis in Biological Sciences, Faculty of Sciences of Bizerte, University of Carthage, Tunis, Tunisia, 187 pp. </strong><span class="ital">(Public Defense: 16 July 2021).</span></p>
  <p align="justify" class="Style4 retrait1">Sunflower (<span class="ital">Helianthus annuus L.)</span> is an important oilseed plant cultivated in Tunisia. However, this crop is threatened by the parasitic plant <span class="ital">Orobanchecumana</span>, causing significant damage. The present study aimed to characterize 33 sunflower accessions using the morphological, molecular and biochemical traits. The evaluation of the behavior of these accessions towards this parasite is one of the main objectives in this work. </p>
  <p align="justify" class="Style4 retrait1">Agro-morphologic assessment was carried out on a total of 23 morphological parameters according UPOV (International Union for the Protection of New Varieties of Plants) descriptors. Analysis of variance revealed a high significant variability among sunflower germplasm providing therefore a good base for future sunflower breeding programs. The PCA (principal component analysis) confirmed this important variability. The two first axes explained 54.4% of the total variation and showed the accessions displayed in 5 groups. The second group (G3 and G4) could offer a great possibility of choice for the selection of improved sunflower varieties with high values for certain agro-morphological characters of interest. Descriptive analysis of qualitative morphological characters showed that the most distinctive characters are the attitude of the heads, the presence of stripes on the seeds, and the shape of the seeds. A dendrogram based on the qualitative and quantitative morphological characters, showed that the studied sunflower collection was composed of six distinct groups. Molecular characterization was performed using 15 SSR markers. The primers applied revealed variable polymorphism. Cluster analysis of the SSR markers separated the studied accessions into 3 distinct groups. This genetic grouping does not seem to depend on the origin of the accessions. The biochemical composition of sunflower oils extracted from achenes, was carried out by gas chromatography. The biochemical parameters showed an important variation between sunflower accessions. </p>
  <p align="justify" class="Style4 retrait1">Evaluation of the behavior of the studied accessions towards <span class="ital">O. cumana</span>, in fields and pots showed that three of the reference lines (TL12, TL15 and TL16) were resistant to broomrape. They did not show any emerged broomrape shoot and the values of their major agro-morphological parameters were not affected by parasitism. Other accessions (TL2, TL5, TL7, TL18, TL22, TL26, TL27, TL29 and TL30) showed a partial resistance to the broomrape. Indeed, they presented a low or moderate level of infestation. In addition, non-significant differences were recorded between infested and non-infested plants for the majorities of the studied characters. However, the rest of the sunflower accessions were susceptible and showed significant reduction for most agro-morphological parameters. The results obtained in Petri dishes confirmed those previously found in pots and in fields conditions. In fact, the TL12, TL15 and TL16 accessions showed the lowest broomrape attachments and germination rate of the parasite. In contrast, the susceptible accessions had the highest tubercle number. The biochemical characterization of sunflower accessions aimed to analyze the effect of parasitism on oil content and fatty acid composition. Indeed, <span class="ital">O.cumana</span> infection did not influence seed oil content in resistant lines contrarily to susceptible accessions. Nevertheless, no relationship was found between fatty acids composition and resistance to broomrape infestation.</p>
  <p align="justify" class="Style4 retrait1">&nbsp;</p>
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
