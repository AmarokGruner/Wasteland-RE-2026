<!DOCTYPE html>
<HTML>
<HEAD>
<LINK REL='Stylesheet' HREF='./style/style1.css'>
<LINK REL='Stylesheet' HREF='./style/map.css'>
<LINK REL='icon' HREF='favicon.png' TYPE='image/png'>
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='pragma' content='no-cache'>
<meta http-equiv='content-language' content='de'>
<script type="text/javascript">
    function openform(URI1,F1) {
      F1 = window.open(URI1,F1);
    }
</script>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  ' onLoad="openform('top.php','upper')"><script type="text/javascript">
<!--
function openDirectHelp() {
    F1 = window.open("directhelp.php?site=faq", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openInfoBox(URL) {
    F1 = window.open(URL+'&popup=1', "infobox", "width=800,height=600,left=150,top=50,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openHelpBox(URL) {
    F1 = window.open(URL+'&popup=1', "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openDynaBox(URL, TARGET, width, height, left, top) {
    F1 = window.open(URL+'&popup=1', TARGET, "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top + ",dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}

var objDrag = null;       // Element, über dem Maus bewegt wurde
var mouseX   = 0;         // X-Koordinate der Maus
var mouseY   = 0;         // Y-Koordinate der Maus
var offX = 0;             // X-Offset des Elements, das geschoben werden soll
var offY = 0;             // Y-Offset des Elements, das geschoben werden soll
var resize = 0;			  // 0 = verschieben, 1 = grösse ändern
var objWidth = 0;         // Zwischenspeicherung der Objektbreite
var objHeight = 0;         // Zwischenspeicherung der ObjektHöhe
var fixed = false;        // Fenster ist angegeftet

IE = document.all&&!window.opera;
DOM = document.getElementById&&!IE;

function init(){
    // Initialisierung der Überwachung der Events
    document.onmousemove = doDrag;
    document.onmouseup = stopDrag;
}
// Wird aufgerufen, wenn die Maus über einer Box gedrückt wird

// Wird ausgeführt, wenn die Maus bewegt wird
function doDrag(ereignis) {
    // Aktuelle Mauskoordinaten bei Mausbewegung ermitteln
    mouseX = (IE) ? window.event.clientX : ereignis.pageX;
    mouseY = (IE) ? window.event.clientY : ereignis.pageY;

	var tempX = 0;
	var tempY = 0;
	var bez = "";

    // Wurde die Maus über einem Element gedrück, erfolgt eine Bewegung
    if (objDrag != null) {

    	if(resize == 0){

            //objDrag.style.width = "600px";
            //objDrag.width = "600px";
            //bez = objDrag.id;
            //objWidth = document.getElementById(bez + "-content").clientWidth;

            // Element neue Koordinaten zuweisen
            tempX = mouseX - offX;
            if(tempX < 0){tempX = 0;}
            if(tempX > document.body.scrollWidth - objDrag.clientWidth){tempX = document.body.scrollWidth - objDrag.clientWidth;}
            objDrag.style.left = (tempX) + "px";

            tempY = mouseY - offY;
            if(tempY < 0){tempY = 0;}
            if(tempY > document.body.scrollHeight - objDrag.clientHeight){tempY = document.body.scrollHeight - objDrag.clientHeight;}
            objDrag.style.top = (tempY) + "px";
        }
        else if(resize >= 1){
            bez = objDrag.id;
            if(resize == 1 || resize == 3){
                tempX = objWidth - parseInt(objDrag.style.left) + mouseX - offX;
                if(tempX < 75){tempX = 75;}
                document.getElementById(bez + "-content").style.width = tempX + "px";
                document.getElementById(bez + "-title").style.width = tempX + "px";
            }
            if(resize == 2 || resize == 3){
                tempY = objHeight - parseInt(objDrag.style.top) + mouseY - offY;
                if(tempY < 75){tempY = 75;}
                document.getElementById(bez + "-content").style.height = tempY + "px";
			}
			
			autoScroll(bez);
        }


    	// Position in Statusleiste ausgeben
    	//window.status = "Box-Position: " + objDrag.style.left + ", " + objDrag.style.top + " / " + objDrag.clientWidth + ", " + objDrag.clientHeight;
    	//window.status = "Debug: " + document.body.offsetHeight + " / " + document.body.clientHeight + " / " + document.body.scrollHeight + " / " + tempY;
    }

    if(document.getElementById('hoverwindow')){
    	autoSize('hoverwindow');
    }
}
// Wird ausgeführt, wenn die Maustaste losgelassen wird
function stopDrag(ereignis) {
    // Objekt löschen -> beim Bewegen der Maus wird Element nicht mehr verschoben
    objDrag = null;
}
function setPosition(objname, left, top) {
	if(!fixed){
		document.getElementById(objname).style.top = top + "px";
		document.getElementById(objname).style.left = left + "px";
	}
}

if(self==top){
	document.body.className = document.body.className + ' popup';
}
function closeWindows(objname) {
	document.getElementById(objname).style.display = "none";
}
function startDrag(objElem) {

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = 0;
}
function rePosition(objname) {
	//autoSize(objname);
	
	fixed = !fixed;
	Pfeilover();	
	
	
	if(fixed){
		document.getElementById(objname).style.position='fixed';
		
		var tmptop = parseInt(document.getElementById(objname).style.top) - parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) - parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
	else{
		document.getElementById(objname).style.position='absolute';
			
		var tmptop = parseInt(document.getElementById(objname).style.top) + parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) + parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
}
function Pfeilover() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb2.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil2.png';
}
function Pfeilout() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb1.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil1.png';
}
function startResize(objElem, resizetyp) {
	var bez = "";

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = resizetyp;

	bez = objElem.id;
    objWidth = document.getElementById(bez + "-content").offsetWidth;
	objHeight = document.getElementById(bez + "-content").offsetHeight;
	
}function autoSize(objname) {
	document.getElementById(objname + "-content").style.width = 50 + "px";
	document.getElementById(objname + "-content").style.height = 50 + "px";
	document.getElementById(objname + "-content").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-title").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-content").style.height = document.getElementById(objname + "-content").scrollHeight + "px";
	autoPosition(objname);
	autoScroll(objname);
}
function autoScroll(objname) {
	document.getElementById(objname + "-content").style.overflow = "hidden";

	if(document.getElementById(objname + "-content").scrollWidth > document.getElementById(objname + "-content").clientWidth + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
	else if(document.getElementById(objname + "-content").scrollHeight > document.getElementById(objname + "-content").clientHeight + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
}
function autoPosition(objname) {
	var rechts = 0;
	var unten = 0;
	var posX = 0;
	var posY = 0;
	
	
	if (mouseX * 2 > document.body.scrollWidth){
		rechts = 0;
	}
	else {
		rechts = 1;
	}
	if (mouseY * 2 > document.body.scrollHeight){
		unten = 0;
	}
	else {
		unten = 1;
	}
	if(rechts == 1 && unten == 1){
		posX = mouseX + 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 1){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 0){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	else if(rechts == 1 && unten == 0){
		posX = mouseX + 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	if(posX < 0){posX = 0;}	if(posY < 0){posY = 0;}	setPosition(objname, posX, posY);
	
	
	//window.status = "Box-Position: " + mouseX + ", " + mouseY + " / " + document.getElementById(objname).clientWidth + ", " + document.getElementById(objname).clientHeight;
}
init();
//-->
</script>
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><a name='top'></a><div class='title'>FAQ</div><div class='text'><h3 class='boxfarbe4 inboxh'>1 Grundfragen:</h3><div class='boxfarbe11 inboxd'>1.1 <a href='#a1-1'>Wie wähle ich meinen Startort?</a></div><div class='boxfarbe9 inboxd'>1.2 <a href='#a1-2'>Was muss ich nach dem Start beachten?</a></div><div class='boxfarbe11 inboxd'>1.3 <a href='#a1-3'>Wie navigiere ich durch das Provinz-Menu?</a></div><div class='boxfarbe9 inboxd'>1.4 <a href='#a1-4'>Wie baue ich einen Weg?</a></div><div class='boxfarbe11 inboxd'>1.5 <a href='#a1-5'>Wie baue ich ein Gebäude?</a></div><div class='boxfarbe9 inboxd'>1.6 <a href='#a1-6'>Wie aktualisiere ich meine Provinz und lasse die Zeit voranschreiten?</a></div><div class='boxfarbe11 inboxd'>1.7 <a href='#a1-7'>Wie komme ich an Stadtfelder?</a></div><h3 class='boxfarbe4 inboxh'>2 Hauptmenü und allgemeine Fragen:</h3><div class='boxfarbe9 inboxd'>2.1 <a href='#a2-1'>Gibt es eine Möglichkeit noch einmal von vorne mit dem Spiel anzufangen?</a></div><div class='boxfarbe11 inboxd'>2.2 <a href='#a2-2'>Was haben die Symbole auf der Karte für eine Bedeutung?</a></div><div class='boxfarbe9 inboxd'>2.3 <a href='#a2-3'>Was hat es mit dem Techlevel auf sich?</a></div><div class='boxfarbe11 inboxd'>2.4 <a href='#a2-4'>Was hat es mit dem Gamelog auf sich?</a></div><div class='boxfarbe9 inboxd'>2.5 <a href='#a2-5'>Warum gibt es so viele Konten und wofür sind die?</a></div><div class='boxfarbe11 inboxd'>2.6 <a href='#a2-6'>Für was steht Diplomatie?</a></div><div class='boxfarbe9 inboxd'>2.7 <a href='#a2-7'>Was genau sind Credits?</a></div><div class='boxfarbe11 inboxd'>2.8 <a href='#a2-8'>Was hat es mit der Bildung auf sich?</a></div><div class='boxfarbe9 inboxd'>2.9 <a href='#a2-9'>Was bringen mir Kulturpunkte und wie bekomme ich diese?</a></div><div class='boxfarbe11 inboxd'>2.10 <a href='#a2-10'>Was bedeutet &quot;unbekannter Rohstoff&quot;?</a></div><div class='boxfarbe9 inboxd'>2.11 <a href='#a2-11'>In meiner neu erworbenen Provinz habe ich einen niedrigeren Techlevel als in meinen anderen Provinzen?</a></div><h3 class='boxfarbe4 inboxh'>3 Provinzmanagent:</h3><h4 class='boxfarbe4 inboxh'>3.1 Werte der Provinz:</h4><div class='boxfarbe11 inboxd'>3.1.1 <a href='#a3-1-1'>Was hat es mit dem Bunker auf sich?</a></div><div class='boxfarbe9 inboxd'>3.1.2 <a href='#a3-1-2'>Hab ich einen Nachteil durch vorzeitiges Aktualisieren/Spulen der Provinz?</a></div><div class='boxfarbe11 inboxd'>3.1.3 <a href='#a3-1-3'>Wie komme ich an Geld?</a></div><div class='boxfarbe9 inboxd'>3.1.4 <a href='#a3-1-4'>Was hat es mit dem PKV auf sich?</a></div><div class='boxfarbe11 inboxd'>3.1.5 <a href='#a3-1-5'>Wie kann ich Geld in eine andere Provinz oder auf das Staatskonto transferieren?</a></div><div class='boxfarbe9 inboxd'>3.1.6 <a href='#a3-1-6'>Wie versorge ich meine Bevölkerung?</a></div><div class='boxfarbe11 inboxd'>3.1.7 <a href='#a3-1-7'>Wie steigere ich die Gesundheit in meiner Provinz?</a></div><div class='boxfarbe9 inboxd'>3.1.8 <a href='#a3-1-8'>Moral - was ist das und wie verändert sich diese?</a></div><div class='boxfarbe11 inboxd'>3.1.9 <a href='#a3-1-9'>Was kann ich tun, um eine Revolte meines eigenen Volkes zu 100% zu vermeiden?</a></div><div class='boxfarbe9 inboxd'>3.1.10 <a href='#a3-1-10'>Warum stimmt bei mir der Verbauch nicht, wenn ich den berechne?</a></div><div class='boxfarbe11 inboxd'>3.1.11 <a href='#a3-1-11'>Für was brauche ich die Vorschau? </a></div><h4 class='boxfarbe4 inboxh'>3.2 Ausbau der Provinz:</h4><div class='boxfarbe9 inboxd'>3.2.1 <a href='#a3-2-1'>Welche Bedeutung hat das Terrain?</a></div><div class='boxfarbe11 inboxd'>3.2.2 <a href='#a3-2-2'>Wie funktioniert die Auf-/ Abwertung von Geländen?</a></div><div class='boxfarbe9 inboxd'>3.2.3 <a href='#a3-2-3'>Wie baue ich ein Gebäude und wie baue ich ein Gebäude zur nächsten Stufe aus?</a></div><div class='boxfarbe11 inboxd'>3.2.4 <a href='#a3-2-4'>Was bringt der Stufenausbau eines Gebäudes?</a></div><div class='boxfarbe9 inboxd'>3.2.5 <a href='#a3-2-5'>Was hat es mit den Stadtfeldern, Landfeldern und Wegen in meiner Provinz auf sich?</a></div><div class='boxfarbe11 inboxd'>3.2.6 <a href='#a3-2-6'>Wie kann ich die Anzahl der Stadtfelder erhöhen?</a></div><div class='boxfarbe9 inboxd'>3.2.7 <a href='#a3-2-7'>Bei welchem Stadtausbau bekomme ich welche Stadtfelder dazu?</a></div><div class='boxfarbe11 inboxd'>3.2.8 <a href='#a3-2-8'>Was hat es mit der Funktion "Bodenschätze" auf sich?</a></div><div class='boxfarbe9 inboxd'>3.2.9 <a href='#a3-2-9'>Was ist denn der Schnellbaumodus?</a></div><div class='boxfarbe11 inboxd'>3.2.10 <a href='#a3-2-10'>Wo kann ich Küstengebäude bauen?</a></div><h3 class='boxfarbe4 inboxh'>4 Handel und Märkte:</h3><div class='boxfarbe9 inboxd'>4.1 <a href='#a4-1'>Wie betreibe ich Handel?</a></div><div class='boxfarbe11 inboxd'>4.2 <a href='#a4-2'>Wie verkaufe ich Waren an mein Volk?</a></div><div class='boxfarbe9 inboxd'>4.3 <a href='#a4-3'>Wie kaufe/ verkaufe ich Waren an einen Mitspieler?</a></div><div class='boxfarbe11 inboxd'>4.4 <a href='#a4-4'>Wie kaufe/ verkaufe ich Waren in einer Provinz?</a></div><div class='boxfarbe9 inboxd'>4.5 <a href='#a4-5'>Was bedeutet der Staatswert von Waren?</a></div><div class='boxfarbe11 inboxd'>4.6 <a href='#a4-6'>Wie transportiere ich Waren zwischen zwei eigenen Provinzen?</a></div><div class='boxfarbe9 inboxd'>4.7 <a href='#a4-7'>Was bringt mir ein Markt in der eigenen Provinz?</a></div><div class='boxfarbe11 inboxd'>4.8 <a href='#a4-8'>Wie kann ich Seehandel betreiben?</a></div><div class='boxfarbe9 inboxd'>4.9 <a href='#a4-9'>Was bringt Handeln nur für Freunde?</a></div><div class='boxfarbe11 inboxd'>4.10 <a href='#a4-10'>Wie funktioniert der Provinzmarkt?</a></div><h3 class='boxfarbe4 inboxh'>5 Krieg und Militär:</h3><div class='boxfarbe9 inboxd'>5.1 <a href='#a5-1'>Wie baue ich eine Armee auf?</a></div><div class='boxfarbe11 inboxd'>5.2 <a href='#a5-2'>Wie greife ich einen anderen Spieler an?</a></div><div class='boxfarbe9 inboxd'>5.3 <a href='#a5-3'>Wie stark kämpfen meine Einheiten?</a></div><div class='boxfarbe11 inboxd'>5.4 <a href='#a5-4'>Wie stark sind Waffen und wie berechnet sich der Bewaffnungswert?</a></div><div class='boxfarbe9 inboxd'>5.5 <a href='#a5-5'>Wie trainiere ich meine Einheiten?</a></div><div class='boxfarbe11 inboxd'>5.6 <a href='#a5-6'>Warum geht das Training viel langsamer als die Ausbildung neuer Einheiten?</a></div><div class='boxfarbe9 inboxd'>5.7 <a href='#a5-7'>Wie beeinflusst ein Bunker meine Kämpfe?</a></div><div class='boxfarbe11 inboxd'>5.8 <a href='#a5-8'>Wie kommt man an Gefangene und was macht man mit ihnen?</a></div><h3 class='boxfarbe4 inboxh'>6 Expansion:</h3><div class='boxfarbe9 inboxd'>6.1 <a href='#a6-1'>Wie besiedle ich erfolgreich eine 2. Provinz?</a></div><div class='boxfarbe11 inboxd'>6.2 <a href='#a6-2'>Was hat es mit den freien Provinzen auf sich?</a></div><div class='boxfarbe9 inboxd'>6.3 <a href='#a6-3'>Wie funktioniert das Übergeben einer Provinz?</a></div><div class='boxfarbe11 inboxd'>6.4 <a href='#a6-4'>Wofür darf ich Provinzen übergeben?</a></div><div class='boxfarbe9 inboxd'>6.5 <a href='#a6-5'>Wieviel Provinzen kann ich besiedeln?</a></div><div class='boxfarbe11 inboxd'>6.6 <a href='#a6-6'>Wie besiedel ich eine Provinz/Insel von einem Schiff/Boten aus?</a></div><h3 class='boxfarbe4 inboxh'>7 Gebäude mit besonderen Auswirkungen:</h3><div class='boxfarbe9 inboxd'>7.1 <a href='#a7-1'>Wozu brauche ich einen Marktplatz?</a></div><div class='boxfarbe11 inboxd'>7.2 <a href='#a7-2'>Was bringt die Bank?</a></div><div class='boxfarbe9 inboxd'>7.3 <a href='#a7-3'>Wie funktioniert das Schlachthaus?</a></div><div class='boxfarbe11 inboxd'>7.4 <a href='#a7-4'>Wozu brauche ich ein Steueramt?</a></div><div class='boxfarbe9 inboxd'>7.5 <a href='#a7-5'>Was bringt der Kontor?</a></div><div class='boxfarbe11 inboxd'>7.6 <a href='#a7-6'>Was bringt mir der Regierungssitz?</a></div><div class='boxfarbe9 inboxd'>7.7 <a href='#a7-7'>Wozu ein Spielfeld bauen?</a></div><h3 class='boxfarbe4 inboxh'>8 Tierwelt:</h3><div class='boxfarbe11 inboxd'>8.1 <a href='#a8-1'>Wieso werde ich von Tieren angegriffen?</a></div><div class='boxfarbe9 inboxd'>8.2 <a href='#a8-2'>Welche Tierarten gibt es und wie stark sind die?</a></div><div class='boxfarbe11 inboxd'>8.3 <a href='#a8-3'>Was bringt ein Kampf gegen Tiere?</a></div><div class='boxfarbe9 inboxd'>8.4 <a href='#a8-4'>Kann man Tiere auch einfangen?</a></div><div class='boxfarbe11 inboxd'>8.5 <a href='#a8-5'>Wie kann ich Tiere einfangen oder jagen?</a></div><h3 class='boxfarbe4 inboxh'>9 Member, Nonmeber, bezahlen, werben:</h3><div class='boxfarbe9 inboxd'>9.1 <a href='#a9-1'>Kann ich als Nonmeber auch spielen?</a></div><div class='boxfarbe11 inboxd'>9.2 <a href='#a9-2'>Welche Vorteile hat ein Member? </a></div><div class='boxfarbe9 inboxd'>9.3 <a href='#a9-3'>Wie bezahle ich?</a></div><div class='boxfarbe11 inboxd'>9.4 <a href='#a9-4'>Wie lauten die Bankverbindung/ Postanschrift?</a></div><div class='boxfarbe9 inboxd'>9.5 <a href='#a9-5'>Was passiert mit dem Geld?</a></div><div class='boxfarbe11 inboxd'>9.6 <a href='#a9-6'>Wie werde ich als Werber für neue Spieler eingetragen?</a></div><div class='boxfarbe9 inboxd'>9.7 <a href='#a9-7'>Was bringt es mir neue Spieler zu werben?</a></div><div class='boxfarbe11 inboxd'>9.8 <a href='#a9-8'>Was kostet VZ für Member?</a></div><h3 class='boxfarbe4 inboxh'>10 Spielclubs:</h3><div class='boxfarbe9 inboxd'>10.1 <a href='#a10-1'>Was bringt ein Stadion/Spielfeld</a></div><div class='boxfarbe11 inboxd'>10.2 <a href='#a10-2'>Welche Vorraussetzungen braucht es für eine Manschaft?</a></div><div class='boxfarbe9 inboxd'>10.3 <a href='#a10-3'>Welche Manschaften kann ich herausfordern?</a></div><div class='boxfarbe11 inboxd'>10.4 <a href='#a10-4'>Wodurch verbessert sich die Clubstärke meines Teams?</a></div><div class='boxfarbe9 inboxd'>10.5 <a href='#a10-5'>Wozu soll ich mein Stadion ausbauen?</a></div><div class='boxfarbe11 inboxd'>10.6 <a href='#a10-6'>Was macht das Publikum</a></div><div class='boxfarbe9 inboxd'>10.7 <a href='#a10-7'>Wozu gibt es unterschiedliche Sportarten?</a></div><div class='boxfarbe11 inboxd'>10.8 <a href='#a10-8'>Woraus ergibt sich die Spielstärke meines Clubs</a></div><div class='boxfarbe9 inboxd'>10.9 <a href='#a10-9'>Was hat es mit den verschiedenen Spieltaktiken auf sich?</a></div><br><br><br><br><h3 class='boxfarbe4 inboxh'><a name='a1'></a>1 Grundfragen:</h3><div class='boxfarbe11 inboxd'><a name='a1-1'></a><b>1.1 Wie wähle ich meinen Startort?</b> <a href='#top'><i>top</i></a><br>---<br><br></div><div class='boxfarbe9 inboxd'><a name='a1-2'></a><b>1.2 Was muss ich nach dem Start beachten?</b> <a href='#top'><i>top</i></a><br>Zunächst: <br />
VZ ist ein Echtzeitspiel. Das bedeutet, dass in deiner Provinz die Zeit genauso verläuft wie in der Realität.<br />
In FAQ 1.6 wird das sog. Spulen erläutert, also das Verstreichenlassen von 24 Stunden in deiner Provinz, womit diese<br />
aktualisiert wird und in dieser Zeit wieder Waren produziert wurden und Ereignisse stattfanden. <br />
Zu Beginn startest du mit ein paar Tagen Zeitguthaben in deiner Provinz. Sobald dieses durch das Spulen<br />
aufgebraucht ist, heißt es warten und vorausplanen. Denn erst wenn in der Realität 24h verstrichen sind, sind<br />
auf deinem Zeitkonto auch wieder 24h zum Spulen verfügbar. <br />
Selbstverständlich kann eine Provinz aber auch früher bereits wieder gespult/aktualisiert werden, wie in 1.6 erklärt.<br />
Die in 24h produzierten Waren werden dementsprechend auf die gespulte Zeit runtergerechnet.<br />
Bestimmte Ereignisse treten aber nur alle 24h ein, wie z.B. die Veränderung der Bevölkerung (Geburten, gestorben).<br />
<br />
Zu den Basics zählt natürlich auch das "richtige" Lesen der Provinzvorschau.<br />
(Menüführung: Provinzdaten -&gt; Vorschau)<br />
Über das EIngabefeld und den "Vorschau berechnen" - Button lässt sich für eine beliebige Anzahl an Stunden<br />
berechnen, was passieren wird und wie viele Waren jeweils produziert/gesammelt werden.<br />
Wenn mehr als 24h auf dem Konto sind, werden aber stets mit jedem Klick auf "Nächster Tag" maximal 24h gespult.<br />
<br />
Wichtig ist, dass du mit den Werten deiner Vorschau planst.<br />
Die oberen Angaben in der Vorschau werden im weiteren Verlauf der FAQ sowie im Begriffsindex unter "Hilfe" erläutert. <br />
Die unteren Angaben deiner Vorschau zeigen dir zu Beginn Lagerbestände, Produktion sowie den Volksverbrauch und<br />
ggf. den industriellen Verbrauch.<br />
Anhand dieser Angaben kannst du vor dem spulen/aktualisieren deiner Provinz einen Blick auf die Entwicklung<br />
werfen und somit feststellen, ob bestimmte Güter einer drohenden Knappheit ausgesetzt sind.<br />
<br />
Zum Bauen von Wegen und Gebäuden (FAQ 1.4 und 1.5) sind sog. Arbeitspunkte notwendig.<br />
Diese werden vom Volk (somit Abhängigkeit von der Anzahl der Bevölkerung) generiert. <br />
Durch den Bau von Wegen erhöht sich die maximale Anzahl deiner Arbeitspunkte.<br />
Denn Menschen können nicht unentwegt bauen und sind irgendwann erschöpft.<br />
Sowohl der Bau als auch der Abriss von Gebäuden und Wegen erfordert diese Arbeitspunkte.<br />
Deshalb: Auch diese laut Provinzvorschau im Auge behalten. Es kann sonst leicht passieren, dass<br />
man unvorsichtig viele Wege baut und keine Punkte mehr für den Bau von Gebäuden übrig hat.<br />
<br />
BEI FRAGEN:<br />
----------------------<br />
Jederzeit gerne Fragen :-)<br />
Aufgrund der Komplexität von VZ herrscht ein reges Verständnis für Fragen aller Art, völlig gleich<br />
wie einfach diese erscheinen Mögen.<br />
Hierzu dient insbesondere das Forum -&gt; Hilfe und Probleme<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a1-3'></a><b>1.3 Wie navigiere ich durch das Provinz-Menu?</b> <a href='#top'><i>top</i></a><br>Klicke dazu zunächst im Menüfenster links im Bild auf "Provinzliste".<br />
Hier wird dir deine erste Provinz angezeigt, die sich in deinem Besitz befindet.<br />
Wenn du diese anklickst, werden dir die folgenden Menüpunkte deiner Provinz in der angezeigt:<br />
- Provinzdaten<br />
- Zivil<br />
- Gebäude<br />
- Arbeit<br />
- Handel<br />
- Militär<br />
- Provinzansicht<br />
Ausgewählt wird nach dem anklicken der Provinz automatisch die Provinzansicht,<br />
deshalb erscheint auch zeitgleich die Ansicht deiner Provinz im großen Spielfenster.<br />
<br />
Mit einem Klick auf "Provinzdaten" findest du die Provinzinfo, Aktuelles, Vorschau, <br />
Provinzlager sowie die Gebäudeliste.<br />
Die Provinzinfo und die Vorschau sind besonders wichtig, dazu später.<br />
<br />
Unter "Zivil" erscheinen dir folgende Punkte:<br />
- Einstellungen (Hier kannst du für diese Provinz z.B. festlegen, ob die Einwohner ohne<br />
Arbeitsplatz Jagen oder Sammeln sollen, später auch die Steuersätze usw.)<br />
- Bodenschätze (Hier kannst du Geologen nach Bodenschätzen suchen lassen wie Kies, Wasser etc.)<br />
- Geldtransfer (Um Geld vom Staatskonto in eine Provinz zu buchen)<br />
- Provinzübergabe (Hier kann die Provinz an einen anderen Spieler übergeben werden)<br />
- Umbenennen (Hier kannst du deiner Provinz sowie deinem Staat einen Namen geben)<br />
<br />
Der Menüpunkt "Gebäude" wird erst interessant, wenn du ein "spezielles Gebäude" errichtet hast.<br />
Dies kann z.B. der Jäger sein. Unter diesem Punkt taucht er dann auf und du kannst festlegen,<br />
welche Tiere er jagen soll.<br />
<br />
"Arbeit" beinhaltet folgende Punkte:<br />
- Spezielle Bauten (dienen dem Ausbau deiner Provinz)<br />
- Bewässern (wenn deine Felder austrocknen, bewässerst du sie über diesen Punkt)<br />
- Wegsystem (eine schnelle Variante zum Wegebau)<br />
- Tiere freilassen (Tiere, die eingefangen wurden, können auch wieder freigelassen werden)<br />
<br />
Im Menüpunkt Handel findest du weitere Punkte, sobald ein Marktplatz errichtet wurde, um<br />
Waren an dein Volk zu verkaufen. Bis dahin bedient sich allerdings dein Volk einfach<br />
an den erwirtschafteten Waren, ohne dafür zu zahlen.<br />
Wenn ein Kontor errichtet wurde, kannst unter diesem Punkt auch die Preise festlegen,<br />
um öffentlich mit anderen Spielern handeln zu können.<br />
<br />
Der Menüpunkt "Militär" dient vorrangig dem Ausbilden von Rekruten, die die Sicherheit<br />
in deiner Provinz gewährleisten. Dazu wird das Ausbildungscamp benötigt.<br />
<br />
<br><br></div><div class='boxfarbe9 inboxd'><a name='a1-4'></a><b>1.4 Wie baue ich einen Weg?</b> <a href='#top'><i>top</i></a><br>Dies kann über die Menüführung automatisch geschehen, unter<br />
Arbeit -&gt; Wegsystem.<br />
Dort kannst du festlegen, welche Wege gebaut werden sollen.<br />
Allerdings werden bei dieser Variante all deine Arbeitspunkte verbraucht.<br />
Alternativ kann man auch über die Provinzansicht seine Provinz<br />
im Spielfenster ansehen, um dort auf ein freies Wegfeld zu klicken.<br />
Dann erscheint dir links in der Menüleiste der Punkt "Bauen".<br />
Durch einen Klick darauf kannst du dieses einzelne angeklickte Feld<br />
nun mit einem Weg bestücken.<br />
Wichtig ist, dass Wege nicht frei irgendwo gebaut werden können, sondern<br />
nur an eine bestehende Kreuzung, also bestehendes Wegsystem<br />
angeschlossen werden können.<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a1-5'></a><b>1.5 Wie baue ich ein Gebäude?</b> <a href='#top'><i>top</i></a><br>Hierzu öffnest du einfach deine Provinzansicht.<br />
Dabei muss beachtet werden, dass Gebäude nur auf Feldern errichtet werden können,<br />
die an das Wegesystem angeschlossen sind.<br />
Ist ein Land- oder Stadtfeld also an einem Feldweg gelegen,<br />
klickst du dieses Feld einfach an und anschließend links im Menüfenster auf "Bauen".<br />
Daraufhin öffnet sich im Spielfenster eine Liste mit allen Gebäuden, die du jetzt dort<br />
errichten kannst. Hier kannst du ein Gebäude deiner Wahl nun bauen.<br />
<br><br></div><div class='boxfarbe9 inboxd'><a name='a1-6'></a><b>1.6 Wie aktualisiere ich meine Provinz und lasse die Zeit voranschreiten?</b> <a href='#top'><i>top</i></a><br>An dieser Stelle kommen wir wieder auf die "Provinzvorschau" zurück, von der im Punkt 1.3 die Rede war.<br />
Über die Menüführung<br />
Provinzdaten -&gt; Vorschau<br />
gelangst du in die Vorschau deiner Provinz.<br />
Ganz oben wird dir auf dieser Seite dein Zeitguthaben angezeigt.<br />
Mit einem Klick auf den Button "Nächster Tag" lässt du für deine Bürger und die Provinz<br />
24 Stunden verstreichen. <br />
Was in diesen 24h passiert, wie sich Moral und Gesundheit entwickeln,<br />
wie viele Bürger geboren werden, zu Arbeitern heranwachsen, wie viel Waren produziert werden,<br />
das alles zeigt dir diese Vorschau an. Auf dem Arbeiten und Kalkulieren mit dieser Vorschau<br />
muss das Hauptaugenmerk liegen.<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a1-7'></a><b>1.7 Wie komme ich an Stadtfelder?</b> <a href='#top'><i>top</i></a><br>Mehr Stadtfelder erlangt eine Provinz durch den Ausbau, der sie vergrößert.<br />
Um eine Provinz auszubauen, müssen bestimmte Waren herangeschafft werden.<br />
Diese werden dir angezeigt unter <br />
Arbeit -&gt; Spezielle Bauten<br />
<br />
<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a2'></a>2 Hauptmenü und allgemeine Fragen:</h3><div class='boxfarbe9 inboxd'><a name='a2-1'></a><b>2.1 Gibt es eine Möglichkeit noch einmal von vorne mit dem Spiel anzufangen?</b> <a href='#top'><i>top</i></a><br>Solltest du dich einmal übernommen oder in der Anfangsphase grundlegende Fehler begangen haben, gibt es die Möglichkeit deinen Account zu resetten. Die Option dazu befindet sich im Hauptmenü oder im Design-Rahmen (meist unten links) unter "Optionen" - "Welt resetten".<br />
Nach der Zustimmung und Ausführung des Resets wird der ursprüngliche Zustand deines Accounts wieder hergestellt. Dadurch verlierst du deinen gesamten Besitz, deine Provinzen und dein Techlevel. Allerdings ist der Reset nur einmal innerhalb 24 Stunden möglich.<br><br></div><div class='boxfarbe11 inboxd'><a name='a2-2'></a><b>2.2 Was haben die Symbole auf der Karte für eine Bedeutung?</b> <a href='#top'><i>top</i></a><br><b>Mauern:</b><br />
(P) = Palisade<br />
(S) = Steinmauer<br />
(F) = Befestigungsmauer<br />
<br />
<b>Armee = Militärische Bodeneinheit:</b><br />
(H) = Händler / Zivile Boden Route<br />
(S) = Schiff<br />
(F) = Flugeinheit<br />
(U) = Unterseeboot<br />
<br />
Farben = wie in Diplo<br />
<br />
(B) = Bunkerprovinz<br />
(R) = Ruine (in dieser verlassenen Provinz stehen Gebäude)<br />
(1) = Provinz ohne Camp<br />
(2) = Provinz mit Camp<br />
(3) = Provinz mit Siedlung<br />
usw.<br />
<br />
(FH) = Provinz besitzt Flughafen<br />
(H1) = Provinz besitzt Hafen für Boote<br />
(H2) = Provinz besitzt Grosshafen für Schiffe<br />
(FH) = Provinz besitzt Flughafen<br />
(K) gelb = Provinz besitzt Kontor<br />
(R) grün = Provinz besitzt Regierungssitz und ist dadurch Hauptstadt<br />
<br />
gekreuzte Schwerter(unten Rechts) = die Provinz wird gerade belagert(Landweg)<br />
gekreuztes Schwert mit Pistole(unten Links) = die Provinz wird gerade belagert(Seeweg)<br />
gekreuzte kleine Schwerter(oben Mitte) = Hier läuft ein Feldkampf<br />
<br />
Armeen werden als Phalanx Kämpfer(Einheit mit Schild und Speer) auf der Karte dargestellt. Eine weiße Einheit bedeutet, dass sich mindestens eine eigene Armee auf dem Provinzfeld befindet. Rot sind alle Spieler, die in der Diplomatie auf Feind gestellt sind. Orange die unerwünschten, Gelb die neutralen oder nicht in der Diplomatieliste aufgeführten, Grün sind die auf Freund gestellten und Blau sind die verbündeten Spieler.<br><br></div><div class='boxfarbe9 inboxd'><a name='a2-3'></a><b>2.3 Was hat es mit dem Techlevel auf sich?</b> <a href='#top'><i>top</i></a><br>Der Techlevel gibt den Stand deiner Technologie und somit die Vielfalt der Gebäude wieder, welche du bauen kannst.<br />
Unter dem Punkt "Hilfe" / "Spielhilfe" - "Gebäude-Info" kannst du dir ansehen, welche Gebäude mit deinem jetzigen Wert möglich sind und welche in naher Zukunft gebaut werden können.<br />
Dein Bunker selbst besitzt eine Techproduktion von 2 und um diese zu erweitern, sind Gebäude (z.B. Feuerstelle) nötig, die dir zusätzliche Punkte bieten.<br />
Beispiel: <br />
Du besitzt 1 Bunker und 2 Feuerstellen, wodurch du 4 Techpunkte pro 24 Stunden bekommst.<br><br></div><div class='boxfarbe11 inboxd'><a name='a2-4'></a><b>2.4 Was hat es mit dem Gamelog auf sich?</b> <a href='#top'><i>top</i></a><br>Das Gamelog zeigt die letzten wichtigen Ereignisse der Karte an. Dies können spielerspezifische Einträge sein, wie Ausbau oder Befestigung einer Provinz, politische Nachrichten wie Revolutionen oder Angriffsmeldungen, aber es können auch Systemnachrichten sein, wie z.B. "Niederlassung durch Löschregel entfernt". Man kann mittels des Menüpunkts "Spielerdaten" - "Spieleinstellungen" auswählen, welche Meldungen man sehen will und wie viele davon angezeigt werden sollen. Member besitzen hier eine Suchfunktion, welche es ihnen ermöglicht direkt nach Einträgen von Spielern und Ereignissen nach Worten zu suchen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a2-5'></a><b>2.5 Warum gibt es so viele Konten und wofür sind die?</b> <a href='#top'><i>top</i></a><br>Es gibt vier Konten, namentlich:<br />
- Provinzkonto<br />
- Volkskonto<br />
- Handelskonto<br />
- Staatskonto<br />
<br />
die im Folgenden genauer erklärt werden.<br />
<br />
Provinzkonto: <br />
Dies ist das Konto in dem sich das Geld dieser Provinz befindet. Hiermit kannst du Gebäude bauen aber auch Lohn und Sold bezahlen.<br />
Alle Ausgaben von dem Konto einer Provinz werden dem Volk dieser Provinz wieder als Vermögen zugeführt.<br />
Der Provinzkontostand einer Provinz wird dir immer links im Bild unter "Geld:" angezeigt, wenn du eine deiner Provinzen über die Provinzliste ausgewählt hast.<br />
<br />
<br />
Volkskonto: <br />
Dieses Konto gibt das Vermögen deines Volkes an. Jede Provinz hat ein eigenes Volkskonto. Alle Ausgaben die in dieser Provinz getätigt werden gehen auf das Volkskonto. Dies sind zum Bsp. Kosten für Gebäude, Lohn, Sold, Kindergeld, Rentenzahlungen oder der Rohstoffsuche. Mit diesem Geld bezahlt dein Volk Steuern und kauft auf Marktständen dieser Provinz Waren ein. Du hast kein zugriff auf dieses Konto. Dieses Konto gehört allein deinem Volk.<br />
Wenn dein Volk zu sehr verschuldet ist, kann es passieren, dass es die von dir erhobenen Steuern nicht mehr zahlen kann. Dies wird dir dann aber in der Vorschau als Warnung angezeigt.<br />
Du kannst das Volkskonto bzw. die Volkskonten durch einen Klick auf "Staatsstatistik" einsehen.<br />
<br />
<br />
Handelskonto: <br />
Jede Provinz mit einem Kontor hat dieses Konto. Das Geld auf diesem Konto wird zum einkaufen neuer Waren genutzt. Kauft ein anderer Spieler in deiner Provinz einige deiner Waren gehen die Einnahmen des Verkaufes auf dieses Konto. Du kannst jederzeit Geld vom Provinzkonto zum Handelskonto oder vom Handelskonto zum Provinzkonto verschieben.<br />
Zu finden ist das Handelskonto unter Handel -&gt; Handelskonto<br />
<br />
<br />
Staatskonto: <br />
Dieses Konto ist das persönliche Konto des Herrschers. Von hier kann man Geld durch Geldtransfer ohne Zeitverlust in jede beliebige Provinz der Karte verschieben. Auch dient das Staatskonto dazu alle Einheiten (militärisch oder zivil) zu bezahlen die sich außerhalb der eigenen Provinzen befinden. Um Geld von einem Provinzkonto auf das Staatskonto zu verschieben benötigt man in dieser Provinz ein Gebäude mit Bankfunktion. Nach dem Bau eines Steueramtes ist es auch möglich einen beliebigen Prozentwert der Täglichen Einnahmen direkt auf das Staatskonto zu übertragen.<br />
ACHTUNG: Wenn das Staatskonto überzogen wird (z.B. weil die bewegende Armee zu teuer wird), gleichen die aktualisierten<br />
Provinzkonten das Staatskonto automatisch aus!<br />
<br />
-----------------------------------------------------------<br />
Zusammenhang von Provinz- und Volkskonto:<br />
<br />
Am wichtigsten sind das Provinzkonto einer jeden Provinz sowie das Volkskonto der jeweiligen Provinz.<br />
Ein Staat funktioniert vom Prinzip her in VZ genauso wie in der Realität.<br />
Dein Volk zahlt von seinem Geld Steuern und kauft die Waren deines Staates ein. Dadurch verliert es natürlich Vermögen. Die Provinz wird reicher.<br />
Das Volk erhält sein Vermögen durch Löhne, Sölder sowie alle anderen Ausgaben, die eine Provinz tätigt.<br />
Wichtig ist also, für eine Ausgewogenheit zu sorgen und darauf zu achten, dass das Volk nicht verarmt.<br />
Im Idealfall hat deine Provinz mehr Einnahmen als Ausgaben nach je 24 Stunden zu verzeichnen.<br />
Dieser Mehrbetrag an Einnahmen kann dann widerum verwendet werden, um neue Gebäude zu bauen, wodurch das Geld auch wieder ans Volk geht.<br />
Mit dieser Systematik sorgst du für ein ständiges Wachstum deiner Provinz.<br><br></div><div class='boxfarbe11 inboxd'><a name='a2-6'></a><b>2.6 Für was steht Diplomatie?</b> <a href='#top'><i>top</i></a><br>Hier kann man festlegen, in welcher Gesinnung man zum gewünschten Partner steht. Als erstes muss man den Spieler mittels des Eingabefeldes in die Liste holen. Bis jetzt sind Freund/Verbündet bzw. Krieg/Unerwünscht synonym, der Spieler steht also auf Neutral.<br />
Wenn ihr jemanden als Freund/Verbündeten deklariert, kann er bei euch die unter Verkauf "nur für Freunde" eingerichteten Waren kaufen (siehe Punkt 3.9). Steht er aber bei euch auf Krieg oder Unerwünscht, so ist das Handeln für ihn bei euch ganz untersagt. Standardmäßig bekämpfen Eure Armeen alle Armeen von Spielern, die auf Feind stehen automatisch, wenn sie ihnen auf einer Provinz begegnen. Außerdem werden alle Spieler, die nicht auf Verbündet stehen automatisch angegriffen, wenn sie eure Grenzen verletzen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a2-7'></a><b>2.7 Was genau sind Credits?</b> <a href='#top'><i>top</i></a><br><br><br></div><div class='boxfarbe11 inboxd'><a name='a2-8'></a><b>2.8 Was hat es mit der Bildung auf sich?</b> <a href='#top'><i>top</i></a><br>Die Bildung gibt Bonus auf die Techproduktion. Je höher die Bildung des Volkes je höher der produzierte tech.<br />
Zusätzlich beeinflusst die Bildung auch das Bevölkerungswachstum. Je höher die Bildung ist umso niedriger wird die Geburtenrate.<br />
<br />
Um eine höhere Bildung zu erreichen muss man das Durchschnittsalter der Bevölkerung erhöhen und/oder Gebäude betreiben welche Bildungspunkte produzieren.<br><br></div><div class='boxfarbe9 inboxd'><a name='a2-9'></a><b>2.9 Was bringen mir Kulturpunkte und wie bekomme ich diese?</b> <a href='#top'><i>top</i></a><br>Die Kulturbildung ist abhängig von deiner Regierungsform, der Ausbaustufe der Provinz, sowie bestimmter Gebäude (z.B.: der Glockenturm).<br />
Du erhältst 1 Kulturpunkt pro Ausbaustufe der Provinz und die durch Gebäude generierten Kulturpunkte.<br />
Deine Regierungsform verändert den Wert um einen gewissen Prozentsatz.<br />
Beispiel:<br />
Mit einer Provinz auf Ausbaustufe 2 (Camp) generierst du 1 Kulturpunkte pro Tag.<br />
Mit einem Glockenturm zusätzlich wären es dann schon 3 Kulturpunkte pro Tag.<br />
<br />
Durch die Kulturbildung erweitert sich der Einfluss deiner Provinz, wodurch dein Machtbereich sich mit der Zeit vergrößert.<br />
Hat dein kultureller Einfluss einen bestimmten Wert erreicht, werden freie Felder auf der Karte ringsum deine Provinz annektiert. <br />
Diese tragen dann deine Flagge und können einfacher besiedelt werden, da sie bereits zu deinem Machtbereich gehören.<br />
<br />
Fremde Kultur in eigenen Provinzen verursachen einen Moralverlust. Auch deine Kultur verursacht bei anderen Spielern dieses Verlust an Moral.<br><br></div><div class='boxfarbe11 inboxd'><a name='a2-10'></a><b>2.10 Was bedeutet &quot;unbekannter Rohstoff&quot;?</b> <a href='#top'><i>top</i></a><br>Dies bedeutet, dass es sich um eine Rohstoff handelt, der dir und deinem Volk noch nicht bekannt ist.<br />
Die unbekannten Rohstoffe lassen sich durch das Sammeln, Jagen, Produzieren und Handeln mit anderen Spielern entdecken und sind dann fortan bekannt.<br />
Beim Handel mit anderen Spielern findest du oft Waren, die du möglicherweise nicht kennst. Sobald du einen Blick in ihren Handelsbereich wirfst, werden dir die neuen Rohstoffe angezeigt.<br />
Das Gleiche geschieht umgekehrt, wenn ein Spieler mit unbekannten Rohstoffen deine Provinz betritt und dich mit diesen Rohstoffen vertraut macht.<br><br></div><div class='boxfarbe9 inboxd'><a name='a2-11'></a><b>2.11 In meiner neu erworbenen Provinz habe ich einen niedrigeren Techlevel als in meinen anderen Provinzen?</b> <a href='#top'><i>top</i></a><br>Das ist so gewollt. Wenn man eine Provinz von einem Spieler bekommt der einen niedrigeren Techlevel als man selber hat bleibt das Techlevel dieser Provinz erstmal auf dem Stand dieses Spielers. Erst im Laufe der Zeit, wenn ihr die Provinz aktualisiert findet diese den Anschluss am Techlevel der anderen Provinzen.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a3'></a>3 Provinzmanagent:</h3><h4 class='boxfarbe4 inboxh'><a name='a3-1'></a>3.1 Werte der Provinz:</h4><div class='boxfarbe11 inboxd'><a name='a3-1-1'></a><b>3.1.1 Was hat es mit dem Bunker auf sich?</b> <a href='#top'><i>top</i></a><br>Um seine erste Provinz besiedeln zu können, öffnet man in einer Provinz den Bunker, in dem man die bisherige Zeit seines Lebens verbracht hat. Während der großen Katastrophe, als die Erdoberfläche verseucht und unbewohnbar war, konnten in den Bunkern einige Menschen überleben. Ein Bunker kann in jeder Provinz der Karte nur einmalig und ausschließlich in unbewohnten Provinzen geöffnet werden. Besiedelt man von dieser Bunkerprovinz eine weitere Provinz, so befindet sich in dieser logischer Weise kein Bunker. Durch Eroberung von Provinzen mit Bunkern kann man keinen weiteren Bunker hinzubekommen, da diese automatisch bei einer Eroberung zerstört werden. Eine Bunkerprovinz ist schwerer zu erobern, als eine normale Provinz.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-1-2'></a><b>3.1.2 Hab ich einen Nachteil durch vorzeitiges Aktualisieren/Spulen der Provinz?</b> <a href='#top'><i>top</i></a><br>Generell gesehen nein. Einige Aktionen werden immer genau zu 24 vollen Stunden ausgelöst (z.B. das älter werden der Einwohner).<br />
Produzierte Rohstoffe werden auf 9 Nachkommastellen gerechnet. Die Angezeigten Werte sind dann alle gerundet. <br />
Du erhälst also nach beispielsweise 8,54 Std. verstrichener Zeit in deiner Provinz die produzierten Waren exakt nach der gespulten Zeit berechnet.<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-1-3'></a><b>3.1.3 Wie komme ich an Geld?</b> <a href='#top'><i>top</i></a><br>Die erste Möglichkeit um an Geld zu kommen ist durch den bau einer Münzerei. Die Münzerei ist nur auf einem Stadtfeld(Camp nötig) baubar und benötigt 1 Werkzeug was bei einem Werkzeugmacher hergestellt werden kann. Die Münzerei benötigt täglich 0,05 Kupfer und produziert damit täglich 1500 Mips.<br />
Nach nur wenigen Tagen kann ein Steueramt gebaut werden. Nach dem bau eines Steueramtes zahlt das Volk Steuern an dich.<br />
Eine weitere möglichkeit an Geld zu kommen besteht darin eigene Waren an andere Mitspieler zu verkaufen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-1-4'></a><b>3.1.4 Was hat es mit dem PKV auf sich?</b> <a href='#top'><i>top</i></a><br>PKV steht für Pro-Kopf-Vermögen. Es gibt Aufschluss darüber, wie reich bzw. arm die Bevölkerung der Provinz ist. Durch das Bebauen der Provinz gibt man Geld an das Volk, durch den Verkauf von Waren an das Volk sowie durch die Steuern entzieht man es ihm.<br />
Ein verschuldetes Volk kann keine Steuern zahlen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-1-5'></a><b>3.1.5 Wie kann ich Geld in eine andere Provinz oder auf das Staatskonto transferieren?</b> <a href='#top'><i>top</i></a><br>Um Geld aus einer Provinz auf das Staatskonto zu transferieren ist eine Bank notwendig . Im Provinzmenüpunkt "Zivil" - "Geldtransfer" kann dann Geld aus der Provinz auf das Staatskonto überwiesen werden. Man kann aber auch, unabhängig von einer Bank unter "Zivil" - "Einstellungen" eine prozentuelle Abgabe an die Staatskasse einrichten. Über den Menüpunkt "Geldtransfer" im Hauptmenü kann das Geld vom Staatskonto dann in jede Provinz (auch fremde) verteilt werden. Das Geld durchläuft somit beim Transfer zwischen zwei Provinzen immer als Zwischenstufe das Staatskonto.<br />
Eine weitere (etwas kompliziertere) Methode ist die Verwendung von Handelskarren für den Geldtransfer. Siehe dafür auch Punkt 3.1.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-1-6'></a><b>3.1.6 Wie versorge ich meine Bevölkerung?</b> <a href='#top'><i>top</i></a><br>Bis zu der Fertigstellung eines Marktplatzes bedient sich das Volk allein und kostenfrei aus dem lager der Provinz.<br />
Für jeden Marktpunkt, den man in einer Provinz zur Verfügung hat, kann man eine Ware an das Volk verkaufen. Die Waren werden zu 150% des Staatspreises vom Volk angekauft. Um die Gesundheit der Bevölkerung hoch zu halten, verkauft man Nahrung (Fleisch, Notrationen,...) und Getränke (Wasser, Milch,...). Darüber hinaus kann man noch Medikamente und Versorungsgüter verkaufen.<br />
Um zu erreichen, dass von einem Gut mehr verkauft wird als von anderen derselben Kategorie kann man mehrere Stände mit demselben Gut ausstatten.<br />
Kleines Beispiel: Eine Provinz verlangt 10 Getränke.<br />
Hat man einen oder mehrere Marktstände mit Wasser, wird der Bedarf mit Wasser gedeckt. Mehrere Stände bringen hier nichts, auch keine Mehreinkünfte.<br />
Hat man einen Milch- und einen Wasserverkäufer, so werden 5 Milch und 5 Wasser verkauft.<br />
Hat man zwei Milch- und einen Wasserverkäufer, so werden 6.7 Milch und 3.3 Wasser verkauft. Obwohl die Gesamtmenge der verkauften Waren konstant bleibt, ändern sich die Einkünfte, da Milch teurer ist als Wasser.<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-1-7'></a><b>3.1.7 Wie steigere ich die Gesundheit in meiner Provinz?</b> <a href='#top'><i>top</i></a><br>Hauptsächlich ist die Gesundheit vom Wohnraum abhängig (Soldaten brauchen übrigens auch Wohnraum!). Weiterhin hilft ein gut ausgebautes Straßennetz, um die Gesundheit zu steigern. Je größer die Provinz, desto besser sollte natürlich auch das Straßennetz sein. Man kann auch Medikamente herstellen oder einkaufen und diese ans Volk verkaufen, um für eine bessere Gesundheit zu sorgen. Außerdem erhöht sich die Gesundheit für jede Nahrungs- und Getränkesorte, die man an das Volk verkauft.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-1-8'></a><b>3.1.8 Moral - was ist das und wie verändert sich diese?</b> <a href='#top'><i>top</i></a><br>Die Moral entscheidet, ob Leute streiken, zuwandern oder abwandern.<br />
<br />
Folgende Faktoren beeinflussen die Moral:<br />
<br />
1. Die Höhe der Steuern: Läßt sich in den "Einstellungen" unter "Zivil" ändern. (ab Steueramt)<br />
VORSICHT! Die Veränderung der Besteuerung hat direkte Auswirkung auf die Moral. Eine Steuersenkung erhöht sie, eine Steuererhöhung senkt sie. Steuererhöhungen nehmen jedoch einen größeren Einfluss als Steuersenkungen!<br />
<br />
2. Die 4 Grundelemente sollten vorhanden sein, sonst sinkt sie (teilweise radikal):  Nahrung (Notration, Fleisch, Kartoffeln,...), Trinken (Wasser, Milch,...), Sicherheit (ca. 1 Soldat auf 10 Einwohner) und Wohnraum (wobei Soldaten auch Wohnraum brauchen).<br />
<br />
3. Verbrauchsgüter: sie steigern die Moral um je einen Punkt pro Verbrauchsgut<br />
<br />
4. Genussgüter: sie steigern die Moral um je 2,5 Punkte pro Genussgut. Allerdings geben Genussgüter einen Malus auf die Gesundheit, man sollte sie daher nur begrenzt verwenden.<br />
<br />
5. Luxusgüter: sie steigern die Moral ebenfalls um je einen Punkt pro Luxusgut. Wenn dein Volk jedoch reich genug ist sich diese Güter auch konsequent zu leisten, geben sie 2 Punkt je gefordertem Luxusgut.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-1-9'></a><b>3.1.9 Was kann ich tun, um eine Revolte meines eigenen Volkes zu 100% zu vermeiden?</b> <a href='#top'><i>top</i></a><br>Das Volk revoltiert genau dann, wenn die Moral auf Null sinkt. Wenn man verhindert, dass die Moral gegen 0 geht, dann ist man auch gegen Revolten sicher. Mehr zur Moral findet man unter Punkt 2.1.8.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-1-10'></a><b>3.1.10 Warum stimmt bei mir der Verbauch nicht, wenn ich den berechne?</b> <a href='#top'><i>top</i></a><br>Der Verbrauch in der Provinz bezieht sich nicht nur auf die Einwohner, sondern auch die Einheiten, die wollen ja schließlich auch versorgt sein. Außerdem ist hier zu beachten, dass neben dem Verbrauch der Verbrauchsgüter zusätzlich immer 0.5 Essen und Trinken pro Einwohner und Einheit verbraucht werden (um den Hunger und den Durst zu stillen), ganz unabhängig von den Verbrauchswerten dieser Rohstoffe und unabhängig davon, wieviele Nahrungsmittel angeboten werden. Auch sind die Leute in der Lage, einige Tage mit weniger als 0.5 Essen und Trinken zu überleben, allerdings verhungern und verdursten die ersten Leute schon ab einer Versorgung von 0.25.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-1-11'></a><b>3.1.11 Für was brauche ich die Vorschau? </b> <a href='#top'><i>top</i></a><br>In der Vorschau im Provinzmenüpunkt "Zivil" sieht man, wie sich die Provinz in der nächsten Zeit entwickeln wird. Standardmäßig ist die Zeit eingestellt welche man gerade zur verfügung hat wenn man jetzt vorspulen würde. Dies kann man aber beliebig verändern. Die Vorschau ist jedoch nur für die nächsten 24 Stunden korrekt. Je weiter man in die Zukunft blicken will, desto unsicherer ist die Prognose. Besonders wichtig ist die Vorschau, um rechtzeitig zu merken, ob die Moral oder die Gesundheit stark absinkt oder ob man noch genug Mips oder Lebensmittel für seine Bevölkerung hat.<br><br></div><h4 class='boxfarbe4 inboxh'><a name='a3-2'></a>3.2 Ausbau der Provinz:</h4><div class='boxfarbe9 inboxd'><a name='a3-2-1'></a><b>3.2.1 Welche Bedeutung hat das Terrain?</b> <a href='#top'><i>top</i></a><br>Die Wahl eines Terraintyps entscheidet über die späteren Produktionsmöglichkeiten. Die meisten Rohstoffe können nur in bestimmten Terrains produziert werden. Von daher ist das Auswählen eines geeigneten Terrains zu Beginn des Spiels sehr wichtig. Insbesondere Terrains, auf denen Industriegüter wie Bauholz oder Stein produziert werden können, sind bevorzugt, da man diese Güter für die meisten anfänglichen Gebäude benötigt. Jedoch ist auch darauf zu achten, dass man selber ein Nahrungsmittel anbauen kann, um seine Bevölkerung zu versorgen. Von daher eignen sich die Wüste, das Ödland oder das Gebirge nicht als Startprovinzen. In der Gebäudeliste kann man genauer sehen, welche Produktionen auf den jeweiligen Terrains möglich sind (dazu die Info des entsprechenden Gebäudes anklicken). In der Vorkommen-Info kann man sehen, welche Bodenschätze es in den jeweiligen Terrains gibt.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-2-2'></a><b>3.2.2 Wie funktioniert die Auf-/ Abwertung von Geländen?</b> <a href='#top'><i>top</i></a><br>Jedes Terrain verfügt über einen Grundwasserspiegel und über Bodenfeuchtigkeit. Letzteres ist für die Auf- und Abwertung relevant. Durch Regen oder künstliche Bewässerung steigt der Wert an, allerdings versickern pro Tag 10% dieses Wassers in das Grundwasser. Jeder Terraintyp hat eine unterschiedliche Bodenfeuchtigkeit, abhängig vor allem von der Regenwahrscheinlichkeit. Wenn der Wert laufend über dem Durchschnitt liegt, so wird das Terrain nach einiger Zeit aufgewertet. Liegt der Wert ständig darunter, wird das Terrain abgewertet. Je stärker der Wert vom Durchschnitt abweicht, desto schneller verändert sich das Terrain.<br />
Im Provinzmenüpunkt "Zivil" unter "Bewässern" kann man neben dem Grundwasserspiegel die Bodenfeuchtigkeit einsehen. Sie wird textuell und mit einer Bewertung dargestellt:<br />
<br />
    * ausreichend bewässert (=)<br />
    * guter Zustand (+)<br />
    * sehr gute Bewässerung (++)<br />
    * zu gut bewässert (+++)<br />
    * überwässert (++++)<br />
    * extrem überwässert (+++++)<br />
<br />
Außerdem wird man hier frühzeitig gewarnt, sollte eine Auf- oder Abwertung bevorstehen, es lohnt sich also regelmäßig reinzuschauen.<br />
Die Wahrscheinlichkeit, dass sich ein Terrain ohne künstliche Bewässerung verändert liegt jedoch bei weniger als 1% über 100 Tage hinaus. Es müsste da schon über Wochen hinweg gar nicht oder ununterbrochen regnen, was äußerst unwahrscheinlich ist.<br />
Dadurch dass Wüsten, Ödländer und auch Steppen eine deutlich niedrigere Bodenfeuchtigkeit haben, ist deren Aufwertung wesentlich einfacher als bspw. die Aufwertung von Wald oder Dschungel.<br />
<br />
Aufwertung:<br />
Wüste zu Ödland zu Steppe zu Grasland zu Wald zu Sumpf<br />
Wüste zu Brachland zu Savanne zu Grünland zu Dschungel zu Tropensumpf<br />
<br />
Hügel und Felsländer sind bis maximal Grasland bzw. Grünland aufwertbar.<br />
<br />
Der Grundwasserspiegel spielt für die Auf- und Abwertung keine Rolle, er hat nach oben hin kein Limit. Wenn das Grundwasser jedoch erschöpft ist, versiegen die Brunnen. Dann muss man warten, bis sich der Grundwasserspiegel wieder erholt hat.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-2-3'></a><b>3.2.3 Wie baue ich ein Gebäude und wie baue ich ein Gebäude zur nächsten Stufe aus?</b> <a href='#top'><i>top</i></a><br>Man geht im Provinzmenü auf den Menüpunkt "Provinz", dann wird eine grafische Übersicht über die eigene Provinz angezeigt. Wenn man auf ein leeres Feld klickt, das an eine Straße grenzt, kann man dort ein Gebäude bauen.<br />
<br />
Manche Stadtgebäude (z.B. Wohnblöcke, Ausbildungseinrichtungen...) kann man weiter ausbauen, indem man das Gebäude anklickt und dann den Punkt "Ausbauen" auswählt. Der Preis der 2. Ausbaustufe steht in der Gebäudeliste neben dem Gebäude in einer runden Klammer.<br />
Die Ausbaustufen verhalten sich wie folgt:<br />
Ausbaustufe	Tech<br />
1	Grundwert<br />
2	Grundwert*2<br />
3	Grundwert*4<br />
4	Grundwert*7<br />
5	Grundwert*11<br />
6	Grundwert*16<br />
7	Grundwert*22<br />
8	Grundwert*29<br />
9	Grundwert*37<br />
10	Grundwert*46<br />
<br />
Wenn man ein Gebäude wieder abreißen will, so bekommt man die Hälfte der Baurohstoffe zurück, aber kein Geld. Man kann keine einzelnen Ausbaustufen abreißen, sondern nur das gesamte Gebäude.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-2-4'></a><b>3.2.4 Was bringt der Stufenausbau eines Gebäudes?</b> <a href='#top'><i>top</i></a><br>Der Stufenausbau bringt vor allem ein Platzersparnis, da man die mehrfache Produktion auf demselben Feld durchführen kann.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-2-5'></a><b>3.2.5 Was hat es mit den Stadtfeldern, Landfeldern und Wegen in meiner Provinz auf sich?</b> <a href='#top'><i>top</i></a><br>Weg: Man kann nur auf den Land-/ Stadtfeldern Gebäude bauen, die an das Wegenetz der Provinz angeschlossen sind. Die Wegkreuzungen verbinden die Wege, Man kann sie nur an Wegen anbauen und umgekehrt. An Stelle von Kreuzungen kann man auch Brunnen bauen.<br />
Stadtfelder: Nur dort können Stadtgebäude (siehe Gebäudeliste) gebaut werden. Je nach Ausbau der Provinz hat man unterschiedlich viele Sektoren zur Verfügung. Bei einem Camp sind es 4 Stück, pro Ausbaustufe kommen dann neue Felder dazu.<br />
Landfelder: Nur dort können Landgebäude gebaut werden.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-2-6'></a><b>3.2.6 Wie kann ich die Anzahl der Stadtfelder erhöhen?</b> <a href='#top'><i>top</i></a><br>Man muss dafür die Provinz weiter ausbauen. Die erste Stufe ist das Camp, die nächste eine Siedlung usw. Das dazugehörige Baumenü "Spezielle Bauten" findet man oberhalb der Karte der Provinz oder unter dem Provinzmenüpunkt "Arbeit". Pro Stufe werden die Stadtfelder mindestens um 4 Felder erweitert, von innen nach außen. Es spielt dabei keine Rolle, ob auf dem Feld schon ein Landgebäude steht, das Feld wird automatisch in ein Stadtfeld umgewandelt. Darum empfiehlt es sich, die Landgebäude am Rand der Karte zu errichten. Das Landgebäude behält aber seine Produktivität auch auf einem Stadtfeld.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-2-7'></a><b>3.2.7 Bei welchem Stadtausbau bekomme ich welche Stadtfelder dazu?</b> <a href='#top'><i>top</i></a><br>Das folgende Diagramm symbolisiert die Provinzkarte mit ihren 10 x 10 Feldern. Die Zahlen geben an, beim wievielten Ausbau ein Feld zum Stadtfeld wird ( Camp = 1 ... Metropole = 8). Landfelder, die nicht zu Stadtfeldern gemacht werden können, tragen ein &apos;x&apos;.<br />
<br />
<div class='center'>x x x x x x x x x x<br />
x x x 8 7 7 8 x x x<br />
x x 8 6 5 5 6 8 x x<br />
x 8 6 4 2 3 4 6 8 x<br />
x 7 5 3 1 1 2 5 7 x<br />
x 7 5 2 1 1 3 5 7 x<br />
x 8 6 4 3 2 4 6 8 x<br />
x x 8 6 5 5 6 8 x x<br />
x x x 8 7 7 8 x x x<br />
x x x x x x x x x x</div><br><br></div><div class='boxfarbe11 inboxd'><a name='a3-2-8'></a><b>3.2.8 Was hat es mit der Funktion "Bodenschätze" auf sich?</b> <a href='#top'><i>top</i></a><br>Bodenschätze sind Rohstofflagerstätten, die normalerweise nicht sichtbar sind. Erst wenn man die Provinz besitzt^und den nötigen Techlevel für den jeweiligen Rohstoff erreicht hat, kann man danach suchen. Dafür wählt man im Provinzmenüpunkt "Zivil" den Link "Bodenschätze", wo man dann gegen einen gewissen Geldbetrag nach Bodenschätzen suchen kann. Falls man fündig wurde, kann man in dieser Provinz das dazugehörige Gebäude für den Abbau des Rohstoffs errichten. Wird man nicht fündig, so gibt es keine Möglichkeit mehr den Rohstoff in dieser Provinz zu finden. Zu den Bodenschätzen zählen z.B. Ton, Wasser, Stein und viele andere (siehe Vorkommen-Info).<br />
Einige Rohstoffvorkommen sind überall möglich, wie unterirdische Wasservorkommen. Aber die Häufigkeit und die Vorkommen hängen vom Terraintyp ab. So sind z.B. viele Rohstoffe nur in gebirgigen Gegenden zu finden, darunter auch Stein. Wenn man einen Vorkommentyp in einer Gegend nicht finden kann, weil es schlichtweg unmöglich ist, dann kann man auch nicht danach suchen.<br />
Unter den Rohstoffvorkommen nimmt Wasser eine Sonderstellung ein: Bei übermässigem Verbrauch von Wasser kann das Grundwasser versiegen. Dann und wenn man beim Suchen nicht fündig wurde, kann man nach einiger Zeit erneut nach Wasser suchen. Das Grundwasser steht auch im Zusammenhang mit der Aufwertung von Provinzen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a3-2-9'></a><b>3.2.9 Was ist denn der Schnellbaumodus?</b> <a href='#top'><i>top</i></a><br>Der Schnellbaumodus bietet die Möglichkeit denselben Gebäudetyp mehrfach direkt hintereinander zu bauen, ohne mühsam jedes Mal die Position auswählen, dann den Baubefehl und dann das Gebäude anklicken zu müssen. Besonders wertvoll ist er beim Wege- und Kreuzungsbau. Dafür wählt man zuerst normal auf der Karte ein Feld aus, geht dann auf "bauen" und dort wählt man beim gewünschten Gebäude statt dem Befehl "bauen" den Befehl "aktivieren" in der Spalte "Schnellbaumodus" aus. Es wird dann die Provinzkarte neu geladen, wo man jetzt nur das ausgewählte Gebäude errichten kann. Beim Klicken auf freie Felder wird dieses Gebäude gebaut, die Seite aber nicht aktualisiert. Man muss also im Schnellbaumodus selber wissen, wo man schon gebaut hat und wo nicht. Das Bauergebnis öffnet sich dann in einem externen Fenster, damit die Provinzkarte nicht beim Bauen verschwindet.<br />
Um den Schnellbaumodus wieder zu verlassen, gibt es einen entsprechenden Link oberhalb der Provinzkarte oder man lädt die Provinz im Provinzmenü neu. Der Schnellabrissmodus funktioniert analog.<br><br></div><div class='boxfarbe11 inboxd'><a name='a3-2-10'></a><b>3.2.10 Wo kann ich Küstengebäude bauen?</b> <a href='#top'><i>top</i></a><br>Küstengebäude, wie z.B. die Entsalzungsanlage, können nur in Provinzen gebaut werden, die direkt an den Ozean grenzen. In diesen Provinzen können diese Gebäude auch nur im äußersten Ring der Landfelder, die an den Ozean stoßen, gebaut werden. Hat man ein Landfeld ausgewählt, welches nicht an den Ozean grenzt, so wird hier das Gebäude mit einem roten "bauen" Link gekennzeichnet und ist somit dort nicht verfügbar bzw. baubar.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a4'></a>4 Handel und Märkte:</h3><div class='boxfarbe9 inboxd'><a name='a4-1'></a><b>4.1 Wie betreibe ich Handel?</b> <a href='#top'><i>top</i></a><br>Grundsätzlich wird zwischen dem Handel mit dem Volk und dem Handel mit Mitspielern unterschieden. So gibt es mehrere Möglichkeiten, Handel zu betreiben:<br />
<br />
    * Handel mit dem Volk<br />
          o über Marktstände nach dem bau eines Marktplatzes<br />
    * Handel mit Mitspielern<br />
          o man schickt seine(n) Handelskarre(n) zu einem Mitspieler und verkauft/kauft Waren, die dieser handeln möchte <br />
          o man stellt in seiner Provinz im Handelsmenü Waren in den Ein- und Verkauf. Dies ist erst nach dem bau eines Kontors möglich.<br />
<br />
Im Provinzmenü hat man unter anderem den Menüpunkt "Handel". Über ihn gelangt man zu einem neuen Menü, wo einem folgende Punkte zur Verfügung stehen:<br />
    * Preise festlegen (ab Kontor)<br />
    * Handelskonto (ab Kontor)<br />
    * Transport<br />
    * Marktstände (ab Marktplatz)<br />
    * Markt (ab Marktplatz)<br />
    * Routenübersicht<br />
    <br><br></div><div class='boxfarbe11 inboxd'><a name='a4-2'></a><b>4.2 Wie verkaufe ich Waren an mein Volk?</b> <a href='#top'><i>top</i></a><br>Um Waren an das Volk verkaufen zu können, benötigt man einen Marktplatz. Bis dahin versorgt sich das Volk kostenfrei aus dem Lager des Bunkers. Pro Marktpunkt kann man dem Volk eine Ware anbieten. Im Provinzmenüpunkt "Handel" unter "Marktstände" kann man die Waren einstellen, die man an das Volk verkaufen möchte. Bei "Rohstoff wählen" gibt man die Ware an, die man seinem Volk neu zur Verfügung stellen will. Wenn man dies bestätigt, wird die Ware in der Liste der verkauften Waren angezeigt.<br />
Beim nächsten Vorspulen kauft der neu eingerichtete Markstand, soweit möglich, für 5 Tage auf Vorrat zum 1,5fachen Warenwert. Diese Waren werden dann nach und nach an die Bevölkerung vom Marktstand verkauft. Die verbrauchten Waren werden dann vom Marktstand wieder aus dem Provinzlager aufgekauft.<br />
Zu dem bietet die Liste einige weitere interessante Felder:<br />
<br />
    * Staatswert<br />
      Gibt den Wert dieser Ware in der eigenen Provinz wieder. Das Volk zahl diesen Preis + 50% pro verkaufte Einheit.<br />
    * im Lager<br />
      Die Menge, die in dieser Provinz in den Lagern liegt.<br />
    * auf Markt<br />
      Diese Menge hat der Markt bereits aus dem Lager gekauft und wird diese an das Volk weiter verkaufen.<br />
      (Man verkauft also nicht direkt ans Volk, sondern der Marktstand kauft von einem die Ware, gibt einem dafür die entsprechende Menge Mips und verkauft diese Waren dann ans Volk)<br />
    * Aufkaufkosten<br />
      Diesen Betrag muss man zahlen, wenn man die Waren, die der Marktstand bereits gekauft hat, zurück haben will.<br />
      (Vorsicht, der Rückkauf ist teurer, als der Verkauf an den Markstand gebracht hat)<br />
    * Autokauf<br />
      Wenn die Ware beim Spulen automatisch an den Markt verkauft werden soll, muss hier "ja" stehen.<br />
      Will man von dieser Ware nichts mehr an den Marktstand verkaufen, muss hier "nein" stehen.<br />
    * Auflösen<br />
      Wenn man die Ware nicht mehr an sein Volk verkaufen möchte, betätigt man diesen Link. Damit kauft man alle verbliebenen Einheiten dieser Ware wieder zu 160% des Warenwertes zurück und löst den Marktstand auf. Wenn keine Ware mehr auf dem Marktstand ist, so kostet natürlich das Auflösen nichts. Damit hat man wieder einen Marktpunkt mehr zur Verfügung und kann eine andere Ware ans Volk verkaufen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a4-3'></a><b>4.3 Wie kaufe/ verkaufe ich Waren an einen Mitspieler?</b> <a href='#top'><i>top</i></a><br>Zu Beginn hat jeder Spieler zwei Handelskarren. Später kann man durch Handel oder durch Produktion beim Karrenbauer weitere erhalten. <br />
Zuerst muss eine Zivile Einheit erstellt werden. Dies kann ein Siedler oder ein Siedler mit Handelskarre sein. Später können die Handelskarren noch mit Pferden ausgerüstet werden um sie schneller zu macher. Ein Siedler mit Handelskarren ohne Pferd ist die langsammste möglichkeit des Handels.<br />
Anschließend können beliebig viele Routen mit dieser erstellten Einheit ausgerüstet werden.<br />
Ist die Handelsroute benannt und ausgerüstet ist kann sie beladen werden und die Provinz verlassen. Nach dem verlassen der Provinz kann der weg der Handelsroute bestimmt werden.<br />
Beim erstellen der Route darf die maximale anzahl der verfügbaren Handelskarren nicht überschritten werden. Nur 20-25 Jährige Bürger können die Provinz verlassen. Gibt es keine Bürger dieser Altersgruppe können keine weiteren Handelsrouten erstellt werden.<br />
Bis die Handelsroute das gewünschte Ziel erreicht hat kann es einige Zeit dauern. Ist die Handelsroute am Ziel angekommen kann die Provinz betreten werden. Dann kann dort gehandelt werden.<br />
<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a4-4'></a><b>4.4 Wie kaufe/ verkaufe ich Waren in einer Provinz?</b> <a href='#top'><i>top</i></a><br>Der Kontor ist voraussetzung um mit anderen Spielern in der gewünschten Provinz handeln zu können. <br />
Im Provinzmenüpunkt "Handel" gelangt man über "Preise festlegen" zu einer Übersicht, wo man alle Waren eintragen kann, die man kaufen bzw. verkaufen will. Man sieht in dieser Tabelle, wieviel die jeweilige Ware beim eigenen Volk wert ist und wieviel man davon auf Lager hat.<br />
Zusätzlich kann man diese Ware(n) nur an/von Freunde(n) und/oder Verbündete(n) (ver)kaufen.<br />
Man kann eine Ware auch mehrfach eintragen, um ein gestaffeltes Preissystem zu erzeugen. So kann man unterschiedliche Preise für seine Freunde, Verbündeten und die übrigen Mitspieler einstellen.<br />
Wenn man Waren ankaufen will, muss man dann noch unter "Handel" das "Handelskonto" mit Mips füllen, da man ansonsten natürlich nichts einkaufen kann.<br><br></div><div class='boxfarbe9 inboxd'><a name='a4-5'></a><b>4.5 Was bedeutet der Staatswert von Waren?</b> <a href='#top'><i>top</i></a><br>Der Staatswert von Rohstoffen gibt Auskunft darüber, wieviel das eigene Volk für die jeweilige Ware bezahlt. In der Übersicht unter "Preise festlegen" kann man sich am Staatswert orientieren, wenn man die Waren zum Einkauf einrichtet. Allerdings ist es sehr sinnvoll einen Betrag in dieser Höhe einzustellen, da das eigene Volk immer 50% mehr bereit ist dafür zu zahlen als der eigene Staatswert.  Dann macht man beim Einkauf fremder Waren 50% gewinn. Zuerst sollte man allerdings immer sein eigenes Volk mit der Ware versorgen, erst die Überschüsse kann man dann verkaufen.  Aber achtung, die anderen Mitspieler werden die Ware nur dann kaufen, wenn sie damit auch Gewinn beim eignen Volk erzielen können.<br />
Kauft man eine Ware billiger ein, als man es anschließend ans Volk weiterverkauft so macht man Gewinn.<br />
Ist der Staatswert in % auf 50 gesunken, so hat das Volk ausreichenden Zugang zu diesem Rohstoff. Der Wert wird nicht tiefer sinken.<br />
Im Punkt "Markstände" ist der Staatswert ebenfalls dargestellt. Hier informiert er zum einen darüber, wieviel das Volk für den Rohstoff zahlt. Zum anderen ist er hier der Basiswert für den Aufkaufwert eines Marktständes.<br><br></div><div class='boxfarbe11 inboxd'><a name='a4-6'></a><b>4.6 Wie transportiere ich Waren zwischen zwei eigenen Provinzen?</b> <a href='#top'><i>top</i></a><br>Ebenso wie der Handel zwischen zwei Spielern läuft auch der Transport von Waren zwischen zwei eigenen Provinzen ab. So ist es auch möglich Geld von einer Provinz in eine andere zu verschieben, bevor man eine Bank gebaut hat.<br />
Es besteht außerdem eine weitere Möglichkeit bei direkt nebeneinander liegenden eigenen Provinzen. In dem Provinzmenüpunkt "Handel" gibt es einen Unterpunkt "Transfer". Wenn angrenzende eigene Provinzen existieren, können hier Waren direkt verschoben werden. Man beachte dabei, dass in beiden Provinzen ausreichend Wegpunkte vorliegen müssen. Die Wegpunkte werden beim Vorspulen der Provinz erhöht. Es kommen jedes Mal Wegpunkte entsprechend der Güte des Wegenetzes hinzu und es kann höchstens der dreifache Wert angespart werden. Mit einem negativen Vorzeichen ist es auch möglich Waren von einer Nachbarprovinz zu beziehen. Geldtransfer ist so allerdings nicht möglich.<br><br></div><div class='boxfarbe9 inboxd'><a name='a4-7'></a><b>4.7 Was bringt mir ein Markt in der eigenen Provinz?</b> <a href='#top'><i>top</i></a><br>Mit einem Markt ist es möglich Waren an das eigene Volk zu verkaufen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a4-8'></a><b>4.8 Wie kann ich Seehandel betreiben?</b> <a href='#top'><i>top</i></a><br>Erste Voraussetzung ist, dass Du über Boote oder Schiffe verfügst. Kannst du käuflich keine Erwerben, hast Du die Möglichkeit, diese selbst mit dem<br />
Bootbauer (vgl. Gebäude-info) zu produzieren.<br />
Weiter wird eine Anlegestelle (vgl. Gebäude-info) benötigt, sozusagen das Kontor für den Seehandel.<br />
Viel wichtiger ist allerdings, dass auch andere Spieler über eine Anlegestelle in ihrer Küstenprovinz verfügen, da Du sonst keinerlei Möglichkeit<br />
zum anlegen und handeln hast.<br />
Es ist also ratsam, vor dem Aufbau der eigenen notwendigen Gebäude zu prüfen, ob auch andere Mitspieler bereits Anlegestellen besitzen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a4-9'></a><b>4.9 Was bringt Handeln nur für Freunde?</b> <a href='#top'><i>top</i></a><br>Wenn man Waren anbietet und dieses Kästchen aktiviert, so stehen die Waren nur für Freunde/Verbündete zum Kauf frei. So kann man eben speziell niedrige Verkaufs- und Einkaufspreise erstellen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a4-10'></a><b>4.10 Wie funktioniert der Provinzmarkt?</b> <a href='#top'><i>top</i></a><br>Auf dem Provinzmarkt kann man manuell Waren an den Markt verkaufen (z.B. wenn man dringend Geld benötigt) bzw. Waren vom Markt ankaufen (z.B. um dem Volk Geld zukommen zu lassen, wenn es stark verschuldet ist).<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a5'></a>5 Krieg und Militär:</h3><div class='boxfarbe9 inboxd'><a name='a5-1'></a><b>5.1 Wie baue ich eine Armee auf?</b> <a href='#top'><i>top</i></a><br>Zu Beginn hat man 20 Soldaten in der Provinz. Diese kann man nicht entlassen, um mehr Einwohner/ Arbeiter zu bekommen, da sonst der Schutz der Provinz nicht mehr ausreichend gewährleistet ist. Daher hat der Bunker eine Mindestbesatzung von 20 Einheiten.<br />
Um seine Armee zu vergrößern kann man Einwohner einer eigenen Provinz zu Soldaten ausbilden. Dazu ist ein Ausbildungscamp oder eine Kaserne notwendig. Im Provinzmenüpunkt "Militär" kann man nach dem Bau eines dieser Gebäude unter "Einheiten ausbilden" Militäreinheiten ausbilden. Diese stehen jedoch nicht sofort zur Verfügung, sondern erst nach dem nächsten Vorspulen. Wenn zum Beispiel nur ein Ausbildungscamp zur Verfügung steht, werden fortan 2 der Bürger zu Soldaten, bis die gewünschte Anzahl Einheiten ausgebildet wurde. Wenn das Ausbildungscamp ausgebaut wurde, eine Kaserne gebaut wurde oder mehrere dieser Gebäude bestehen, werden natürlich dementsprechend mehr Soldaten ausgebildet. Wenn keine neuen Einheiten ausgebiltet werden, dann trainieren diese Gebäude automatisch die vorhandenen Einheiten. Maximal können diese aber nur einen Trainingswert von 100 erreichen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a5-2'></a><b>5.2 Wie greife ich einen anderen Spieler an?</b> <a href='#top'><i>top</i></a><br>Vorraussetzung für einen Angriff auf einen Spieler ist eine Kriegserklärung. Kriegserklärungen sind erst im späteren Spielverlauf möglich. Man benötigt eine Staatsform die Kriege erlaubt.<br />
Militärische Einheiten werden genauso wie Ziviele Handelsrouten gesteuert.<br><br></div><div class='boxfarbe9 inboxd'><a name='a5-3'></a><b>5.3 Wie stark kämpfen meine Einheiten?</b> <a href='#top'><i>top</i></a><br>Bei den militärischen Einheiten kommt es nicht nur auf die Anzahl an, sondern auch ihre Ausbildung, ihre Bewaffnung und ihre Fitness bestimmen ihre Kampfkraft.<br />
<br />
Hat eine Einheit eine Fitness oder ein Training von 0 bzw. 50, sinkt ihr Angriff und ihre Nahkampf-Verteidigung auf 50 bzw. 75% ab.<br><br></div><div class='boxfarbe11 inboxd'><a name='a5-4'></a><b>5.4 Wie stark sind Waffen und wie berechnet sich der Bewaffnungswert?</b> <a href='#top'><i>top</i></a><br>Beim erstellen einer Einheit kann man vergleichen wie stark oder wie schnell die Einheit im Spielverlauf sein wird.<br />
Um eine Einheit erstellen zu können müssen Waffen und/oder Rüstungsteile im Lager vorrätisch sein. Ohne ein Schwert im Lager ist es nicht möglich die Einheit Schwertkämpfer zu erschaffen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a5-5'></a><b>5.5 Wie trainiere ich meine Einheiten?</b> <a href='#top'><i>top</i></a><br>Wenn die Ausbildungseinrichtungen (Ausbildungslager und Kaserne) gerade keine neue Einheiten auszubilden haben, dann trainieren sie die schon vorhandenen. Dadurch steigt der Trainingswert der Soldaten bis zu einem Maximum von 100.<br><br></div><div class='boxfarbe11 inboxd'><a name='a5-6'></a><b>5.6 Warum geht das Training viel langsamer als die Ausbildung neuer Einheiten?</b> <a href='#top'><i>top</i></a><br>Jede Person, und sei sie noch so ungebildet, hat eine gewisse Kampfkraft. Damit die besser wird, muss viel Zeit investiert werden. Außerdem hängt die Geschwindigkeit, wie sich der Trainingswert erhöht auch von der Einheitenanzahl ab. Wenn man also doppelt soviele Einheiten hat, dann dauert das auch doppelt so lange mit gleich vielen Trainingsanlagen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a5-7'></a><b>5.7 Wie beeinflusst ein Bunker meine Kämpfe?</b> <a href='#top'><i>top</i></a><br>Der Bunker schützt nur gegen Angriffe in der Provinz, in der er steht. Ein Angriff von einer Bunkerprovinz aus erhält keinen Bonus, ist also so effektiv wie jeder andere auch. Siehe auch Punkt 4.3.<br />
Bei 100% Bunkerbonus ist der Verlust um 80%, also 4/5, kleiner. Anstelle 10 Einheiten verliert man als Verteidiger nur 2.<br />
Der Bunkerbonus bezieht sich auf die Leute, die im Bunker wohnen können, also 100. Wenn man über 100 Einwohner + Soldaten hat, sagen wir z.B. mal 200, dann berechnet sich der Bunkerbonus wie folgt:<br />
80% / (150{Einwohner}+50{Einheiten}) * 100{Bunkerplatz} = 40%<br />
Das heißt also, dass in diesem Fall die Verlustrate um 40% kleiner ist.<br />
Hat man weniger als 100 (Einwohner + Armee) wird der Bonus aber nicht höher als 80%.<br><br></div><div class='boxfarbe11 inboxd'><a name='a5-8'></a><b>5.8 Wie kommt man an Gefangene und was macht man mit ihnen?</b> <a href='#top'><i>top</i></a><br>Wenn man eine bewohnte Provinz, in der ein Mitspieler seinen Wohnsitz hat, erfolgreich angegriffen hat, wird dieser Spieler zum Gefangenen. Unter dem Menüpunkt "Gefangener" kann man diesen:<br />
<br />
zu Verwalter ernennen:<br />
Wenn man einen Spieler zum Verwalter ernennt, lässt man ihn nicht nur frei sondern übergibt ihm auch gleich die Provinz in der er gefangen ist. Das ist dann sinnvoll wenn ein Freund von euch von einem anderen Spieler geschlagen wurde. So kannst du seine Provinz für ihn zurückerobern.<br />
<br />
frei lassen:<br />
Wenn du den Spieler freilässt dann verbleibt er zwar in deiner Provinz ist aber kein gefangener mehr. Das heisst der Spieler selbst kann sich mit einer Armee bei dir abholen. Beim Freilassen des Spielers wandert dessen Staatskonto als Freikaufsumme auf dein eigenes Staatskonto.<br />
<br />
ins Exil:<br />
Wenn du den Spieler ins Exil verbannst, schickst du ihn einfach fort. Dieser Spieler irrt dann im Exil herum und kann auch von andere Spieler gefunden und gefangen genommen werden. Dieser Spieler kann sich dann aber auch unter anderem eine freie Provinz übernehmen sollte er Provinzlos sein. Das ist die normalste Strafe mit der man seine Feinde belegt. Das hat auch keine weiteren Konsequenzen auf deinen Ruf.<br />
<br />
exekutieren:<br />
Wenn du ein Spieler hinrichtest ist er aus dem Spiel raus und muss von vorne beginnen. Allerdings kann so eine Hinrichtung inselweite Konsequenzen haben. Von einem Rufverlust mal abgesehen. Allerdings kann die hinrichtung eines Tyrrannen auch den Gegenteiligen effekt haben. Das Exekutieren funktioniert nur wenn der Spieler keine Provinzen mehr besitz. Erst wenn ein Spieler also keine Anhänger mehr besitzt kann man ihn auch Hinrichten.<br />
<br />
<br />
Der gefangene Spieler kann, während er im Gefängnis ist, seine noch vorhandenen Routen und Provinzen weiterverwalten, allerdings beeinflusst seine Gefangenschaft die Moral aller verbleibenden Provinzen negativ. Und sein Staatskonto ist gesperrt. Er kann zwar neues Geld ins Staatskonto verschieben um seine Freikaufsumme zu erhöhen, er kann das Geld aber nicht mehr aus dem Staatskonto entfernen. Daher sollte er sehr wohl darauf bedacht sein, über eine Freilassung zu verhandeln.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a6'></a>6 Expansion:</h3><div class='boxfarbe9 inboxd'><a name='a6-1'></a><b>6.1 Wie besiedle ich erfolgreich eine 2. Provinz?</b> <a href='#top'><i>top</i></a><br>1.Im laufe des Spiels wird dein Kultureller Einfluss auf die Nachbarländer steigen und dein Reich vergrößern. Mit ausreichend Tech für ein Gründunsgebäude kann eines dieser neu erworbenen Gebiete besiedelt werden.<br />
2.Siedler per Handelsroute auf das neue Feld schicken (siehe das Versenden  Handelskarren)<br />
3.Rohstoffe auf die selbe Handelsroute packen<br />
- Die Rohstoffe müssen für ein Gründungsgebäude reichen.<br />
- Unter Spielhilfe/Gebäudeliste finden ihr alle Gründungsgebäude<br />
4. Unter Handelskarren besiedeln anklicken in der Route mit den Rohstoffen und den Siedlern<br><br></div><div class='boxfarbe11 inboxd'><a name='a6-2'></a><b>6.2 Was hat es mit den freien Provinzen auf sich?</b> <a href='#top'><i>top</i></a><br>Dies sind Provinzen, in denen eine Revolution stattgefunden hat oder die von ihrem Herrscher aufgegeben worden sind. Sie gehören niemanden, es sind jedoch weiterhin militärische Einheiten vorhanden, die sich gegen jeden Eindringling verteidigen! Das heißt, dass freie Provinzen nur für einen Neustart "frei" sind. In jeder anderen Hinsicht verhalten sich freie Provinzen wie Spielerprovinzen und müssen angegriffen werden.<br><br></div><div class='boxfarbe9 inboxd'><a name='a6-3'></a><b>6.3 Wie funktioniert das Übergeben einer Provinz?</b> <a href='#top'><i>top</i></a><br>Eine Provinz zu übergeben ist die einzige erlaubte Methode die Provinzübergebefunktion. Der Spieler ist selbst dafür verantwortlich zu prüfen ob die Übergabe legal ist.<br />
Die folgenden Punkte müssen alle erfüllt sein, damit eine Übergabe erst möglich ist:<br />
<br />
1. Beide Spieler müssen miteinander verbündet sein. Bündnisse stellt man im Diplomatiemenü ein.<br />
2. Beide Spieler müssen auf der selben Insel sein.<br />
3. Das Spiel hat eine Funktion die prüft ob die Übergabe in irgend einer Form die Spielstärke zu stark beeinflusst. Bei der Übergabe steht dann eine Meldung warum diese Übergabe verweigert wird. Diese Provinz darf dann nicht übergeben werden. Wird versucht eine solche Provinz via Militärfunktion zu übergeben, wird die betroffene Provinz als Strafe von den Admins gelöscht!<br />
Wenn man die Provinz trotzdem übergeben will, dann wende man sich an einen Admin für eine Sondererlaubnis. Dieser prüft dann ob die Übergabe keine Übervorteilung des Spielers ist.<br />
<br />
Sind diese Punkte erfüllt, so kann der Spender im Provinzmenü unter "Zivil" - "Provinzübergabe" den Empfänger wählen. Man kann eine Provinz auch sich selbst überlassen und sie einfach nur aufgeben. Auf jeden Fall wird die Übergabe ausführlich im Gamelog für alle Spieler sichtbar notiert.<br><br></div><div class='boxfarbe11 inboxd'><a name='a6-4'></a><b>6.4 Wofür darf ich Provinzen übergeben?</b> <a href='#top'><i>top</i></a><br>Eine Provinzübergabe mit anschließendem Gebäudebau im höheren Tech für andere Spieler ist ganz klar verboten.<br />
Die Übergaberegeln im einzelnen:<br />
<br />
    * Provinztausch und/oder Provinzverkauf, solange keiner der Spieler total übervorteilt wird.<br />
    * Das Verschenken von Provinzen von Spieler X an Spieler Y ist nur dann erlaubt:<br />
          o wenn Spieler X nicht resettet oder das Spiel verlässt.<br />
          o wenn es sich nicht ein zu großer Teil des Reiches ist.  (Scriptkontrolle)<br />
          o wenn nicht Gebäude gebaut oder nach Rohstoffen gesucht wird, welche Spieler X noch nicht bauen bzw. verwenden kann, Spieler Y aber schon.<br />
          o wenn nicht der Status "Entwicklungsstaat" dafür missbraucht wird, das Volk schneller wachsen zu lassen.<br />
    * Das temporären übergeben einer Provinz ist nicht erlaubt und wird mit Sicherheit eine Untersuchung durch das Adminteam geben.<br />
<br />
Alles was hier nicht erwähnt ist, ist prinzipiell verboten. Also besser erst nachfragen und erst, wenn ein Admin das Ok dafür gibt, ist es erlaubt. Die Regeln gelten für alle, es wird also keine Ausnahmen geben.<br><br></div><div class='boxfarbe9 inboxd'><a name='a6-5'></a><b>6.5 Wieviel Provinzen kann ich besiedeln?</b> <a href='#top'><i>top</i></a><br>Es gibt kein maximum an Provinzen die du besiedeln darfst. Abhängig von deiner Staatsform senkt jede zusätzliche Provinz die Moral aller deiner Provinzen. <br />
<br />
Wie viele Provinzen man ohne Malus mit deiner momentanen Regierungsform halten kann, ist in der <a href='regierungenlist.php' target='_blank'>Liste der Regierungsformen</a> nachlesbar. Deine eigene Regierungsform findest du in deiner eigenen Spielerinfo unter <a href='diplomatie.php' target='_blank'>Diplomatie</a> oder in der Vorschau deiner Provinzen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a6-6'></a><b>6.6 Wie besiedel ich eine Provinz/Insel von einem Schiff/Boten aus?</b> <a href='#top'><i>top</i></a><br>Das Prinzip ist im Grunde das gleiche wie an Land, nur dass es hier ein paar Besonderheiten<br />
zu beachten gilt. Die einzelnen Schritte sind im Folgenden aufgelistet:<br />
<br />
- Schiff/Boote beladen mit ausreichend Material, Geld UND (ganz wichtig) auch Siedler<br />
in der Route erstellen via "Einheiten erstellen". Diese müssen in der Route mit<br />
enthalten sein, da die Route, die die Besiedelung durchführt, ausnahmsweise<br />
ohne Anlegestelle oder Hafen "die Provinz betreten kann" zwecks der Besiedelung.<br />
<br />
- Schiff direkt zur gewünschten Provinz entsenden<br />
- Nach Ankunft die Route auswählen und wie bekannt auf "Provinz besiedeln" klicken<br />
- Außenposten bauen<br />
- Material entladen<br />
- sofort nach dem Entladen des Materials "zurück zur Route" klicken<br />
- jetzt auf "Einheiten erstellen" klicken und die Siedler abladen durch "Einheiten auflösen"<br />
<br />
Nun sollten auch in der neu besiedelten Provinz ausreichend Arbeitspunkte vorhanden sein,<br />
um direkt Wege zur Küste und einen Hafen/Anlegestelle errichten zu können.<br />
Ist diese(r) erst einmal gebaut, kann das Schiff/Boot auch jederzeit an- und ablegen<br />
und Nachschub liefern.<br />
<br />
+++Empfehlung: Für die Besiedelung vom Schiff aus wird eine Anzahl von ca. 50 Siedlern<br />
empfohlen, die der Route direkt zum Zwecke der Besiedelung hinzugefügt werden sollten.<br />
<br />
ALTERNATIVE:<br />
----------------------<br />
Wer bereits besiedelt hat ohne obige Besonderheit zu beachten oder einfach einen alternativen<br />
Weg ausüben möchte, wählt eine sog. "Kombiroute" nach der Besiedelung der Provinz, also<br />
nach dem Bau des Außenpostens.<br />
- Sowohl Karren als auch Handelsboote/Schiff in ein und dieselbe Route packen via<br />
"Einheiten erstellen".<br />
- Siedler aufladen nicht vergessen (auch über Einheiten erstellen)<br />
- Route zur besiedelten Provinz entsenden<br />
- Bei Ankunft gibt die Route die möglichkeit "an Land gehen" (klicken).<br />
Nun sind sozusagen die Karren im Einsatz, statt Boot/Schiff und können die Provinz<br />
problemlos betreten. Eure Siedler können abgeladen werden.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a7'></a>7 Gebäude mit besonderen Auswirkungen:</h3><div class='boxfarbe9 inboxd'><a name='a7-1'></a><b>7.1 Wozu brauche ich einen Marktplatz?</b> <a href='#top'><i>top</i></a><br>Ein Marktplatz bringt dir Marktstände mit denen du Waren an dein Volk verkaufen kannst. Der Verkauf von Waren an dein Volk bietet eine der größten Einnahmequellen für dich.<br />
Das Volk kauft Nahrung, Getränke, Medikamente, Verbauchs-, Luxus- und Genussgüter.<br><br></div><div class='boxfarbe11 inboxd'><a name='a7-2'></a><b>7.2 Was bringt die Bank?</b> <a href='#top'><i>top</i></a><br>Neben einem Bonus von 20% in den Steuereinnahmen kann man in Provinzen mit Bank, Geld direkt auf das Staatskonto überweisen. Im Provinzmenü kann man unter "Zivil" - "Geldtransfer" einstellen, wie viel in die Staatskasse wandern soll.<br />
Das Zusätzliche Geld stammt allerdings auch aus dem Volksvermögen.<br />
<br><br></div><div class='boxfarbe9 inboxd'><a name='a7-3'></a><b>7.3 Wie funktioniert das Schlachthaus?</b> <a href='#top'><i>top</i></a><br>Nach dem Bau des Schlachthauses findet man unter dem Provinzmenüpunkt "Arbeit" den Link "Schlachthof". Hier sieht man die verschiedenen vorhandenen Tiere, ihre Anzahl und die Fleischmenge, die man pro Tier erhält. In der Spalte "Menge" gibt man nun ein, wie viele Tiere man schlachten möchte und nach einem Klick auf "ausführen" bekommt man die Information, wieviel Fleisch man dadurch erhalten hat. Der Schlachthof ist nicht vom Vorspulen abhängig. Sobald man also Tiere geschlachtet hat, hat man das daraus gewonnene Fleisch sofort im Lager zur Verfügung. <br />
Desweiteren geben einige Tiere weitere Rohstoffe. Z.B. Häute, Felle, Federn oder Pelze<br><br></div><div class='boxfarbe11 inboxd'><a name='a7-4'></a><b>7.4 Wozu brauche ich ein Steueramt?</b> <a href='#top'><i>top</i></a><br>Nach dem bau eines Steueramtes bezahlt dein Volk an dich Steuern. Es ist möglich das Rentenalter festzulegen oder in den Laboren zusätzliches Geld herzustellen.<br />
Allerdings kommen nun auch Kosten auf dich zu. Das Volk fordert Lohn, Sold und Rentenzahlungen.<br />
Zusätzlich ermöglicht dir das Steueramt die sog. Bankfunktion (Geld direkt ins Staatskonto transferieren) und bildet Gewerbepunkte (Produktion von "frischem Kapital").<br />
Das Steueramt kann nach dem Bau wieder abgerissen werden. Die Steuern und Löhne als Funktion bleiben erhalten, nicht aber die Gewerbepunkte und Bankfunktion.<br><br></div><div class='boxfarbe9 inboxd'><a name='a7-5'></a><b>7.5 Was bringt der Kontor?</b> <a href='#top'><i>top</i></a><br>Nach dem Bau eines Kontors kann in der eigenen Provinz der Handel mit anderen Spielern aufgenommen werden.<br />
Im Provinzmenü Handel erscheinen die Links Handelsinfo, Handelskonto und Preise festlegen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a7-6'></a><b>7.6 Was bringt mir der Regierungssitz?</b> <a href='#top'><i>top</i></a><br>Im Regierungssitz kann man die Staatsform der aktuellen Regierung auswählen. Jede Staatsform hat Vor- und Nachteile (vgl. Hilfe -&gt; Regierungsformen). Der Regierungssitz kann nur einmal gebaut werden. Dort wo er steht ist auch die Hauptstadt des Staates. Fortgeschrittenere Regierungsformen erfordern dann auch eine gewisse Mindestausbaustufe des Regierungssitzes.<br><br></div><div class='boxfarbe9 inboxd'><a name='a7-7'></a><b>7.7 Wozu ein Spielfeld bauen?</b> <a href='#top'><i>top</i></a><br>Der Bau eines Spielfeldes ermöglicht die Teilnahme an Sportarten sowie die Neugründung von Sportarten.<br />
So kann eine Provinz eine Mannschaft aufstellen und sich an dem weltweiten Sport beteiligen.<br />
<br />
Näheres hierzu unter den Punkten 10.1 - 10.9 -&gt; Spielclubs<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a8'></a>8 Tierwelt:</h3><div class='boxfarbe11 inboxd'><a name='a8-1'></a><b>8.1 Wieso werde ich von Tieren angegriffen?</b> <a href='#top'><i>top</i></a><br>Tier greifen einem nur aus Hunger in der eigenen Provinz an. Die Fleischfresser attackieren also Provinzen nur wenn sie kurz vor dem Verhungern sind. Planzenfresser dagegen werden nicht die Provinz attackieren sondern nur die Felder fressen. Einige sehr scheue Tiere werden allerdings eher verhungern, als dass sie sich der Siedlung nähern.<br><br></div><div class='boxfarbe9 inboxd'><a name='a8-2'></a><b>8.2 Welche Tierarten gibt es und wie stark sind die?</b> <a href='#top'><i>top</i></a><br>Die Tierarten sind ein Geheimniss in der Verbrannten Zone, erst wenn man eine Tierart gefunden hat bekommt man auch die Daten über diese.<br><br></div><div class='boxfarbe11 inboxd'><a name='a8-3'></a><b>8.3 Was bringt ein Kampf gegen Tiere?</b> <a href='#top'><i>top</i></a><br>Die meisten Tierarten kann man jagen um Fleisch aus ihnen zu gewinnen. Bei einigen Tieren dagegen ist das Fleisch ungenissbar und man erhällt einen anderen Rohstoff wenn man sie erlegt.<br />
Es gibt auch noch andere Gründe die Tiere zu bekämpfen. Wenn sie z.B. zur Plage werden und immer wieder eure Felder fressen sollte man sich auch ihrer annehmen, da die Ernteausfälle ganz schön enorm sein können.<br><br></div><div class='boxfarbe9 inboxd'><a name='a8-4'></a><b>8.4 Kann man Tiere auch einfangen?</b> <a href='#top'><i>top</i></a><br>Ja man kann. Einige der Tierarten kann man zämen und zur Zuchthaltung einfangen. Die Tiere einzufangen ist allerdings um einiges schwerer als sie zu erlegen. Es sind aber bei weitem nicht alle Tiere einfangbar.<br><br></div><div class='boxfarbe11 inboxd'><a name='a8-5'></a><b>8.5 Wie kann ich Tiere einfangen oder jagen?</b> <a href='#top'><i>top</i></a><br>Um Tiere einzufangen oder zu jagen musst du deine Arbeitslosen jagen schicken. Natürlich können sie dann an diesem Tag nicht sammeln gehen. Achte also vor dem jagen ob genug Nahrungsmittel im lager liegen. Um sie jagen zu schicken gehe auf Ziviel / Einstellungen und wähle jagen. Bis dies wieder geändert wird gehen deine Arbeitslosen jagen.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a9'></a>9 Member, Nonmeber, bezahlen, werben:</h3><div class='boxfarbe9 inboxd'><a name='a9-1'></a><b>9.1 Kann ich als Nonmeber auch spielen?</b> <a href='#top'><i>top</i></a><br>Ja klar, kann man, die allermeisten Funktionen sind für Nonmember unbegrenzt nutzbar. Welche Funktionen eingeschränkt sind siehe unter Punkt 9.2.<br><br></div><div class='boxfarbe11 inboxd'><a name='a9-2'></a><b>9.2 Welche Vorteile hat ein Member? </b> <a href='#top'><i>top</i></a><br>An den Membervorteilen wird derzeit noch gearbeitet.<br />
<br />
<br />
1. Als Member ist man befreit von jeder lästigen Werbung im Spiel.<br />
2. Ein Memberaccount wird nicht gelöscht, solange der Account bezahlt ist.<br />
3. Für die Member steht im Gamelog eine spezielle Suchfunktion zur Verfügung, welche es ermöglicht, gezielt nach Aktionen von Spielern zu suchen.<br />
4. Für die Member steht ein Hilfsrechner beim Handel bereit.<br />
5. Member können den Startort frei wählen sofern dieser noch frei und im Spielbereich liegt.<br />
<br />
Bei Bedarf können und werden weitere Vorteile eingebaut.<br><br></div><div class='boxfarbe9 inboxd'><a name='a9-3'></a><b>9.3 Wie bezahle ich?</b> <a href='#top'><i>top</i></a><br>Betragsbegleichung erfolgt in der EU über ein Bankkonto in Deutschland und über ein Postkonto in der Schweiz oder einfach per Post.<br><br></div><div class='boxfarbe11 inboxd'><a name='a9-4'></a><b>9.4 Wie lauten die Bankverbindung/ Postanschrift?</b> <a href='#top'><i>top</i></a><br>Nachzulesen <a href='memberinfo.php' target='_blank'>hier</a>.<br><br></div><div class='boxfarbe9 inboxd'><a name='a9-5'></a><b>9.5 Was passiert mit dem Geld?</b> <a href='#top'><i>top</i></a><br>Mit dem Geld werden die Serverleitung und der Server selbst bezahlt.<br><br></div><div class='boxfarbe11 inboxd'><a name='a9-6'></a><b>9.6 Wie werde ich als Werber für neue Spieler eingetragen?</b> <a href='#top'><i>top</i></a><br>Um mit seinem Nick für VZ zu werben ist es wichtig, an die geworbenen Spieler einen Link mit dem Parameter worb=Spielername zu übergeben. Fertige Linksysteme und Banner gibt es <a href="http://v2.verbranntezone.ch/memberinfo.php">hier</a>.<br><br></div><div class='boxfarbe9 inboxd'><a name='a9-7'></a><b>9.7 Was bringt es mir neue Spieler zu werben?</b> <a href='#top'><i>top</i></a><br>Der Spieler, den jemand zu VZ gebracht hat, nennen wir dann Worbspieler. Wenn dieser Spieler für seinen Account bezahlt, profitiert man zusätzlich. Für jeden Worbspieler bekommt man 25% von der Zeit gut geschrieben, die der Worbspieler gutgeschrieben bekam. Also wer 4 Worbspieler geworben hat, die für 1 Jahr bezahlt haben, kann man 1 Jahr Memberschaft umsonst geniessen.<br><br></div><div class='boxfarbe11 inboxd'><a name='a9-8'></a><b>9.8 Was kostet VZ für Member?</b> <a href='#top'><i>top</i></a><br>Nachzulesen <a href='memberinfo.php' target='_blank'>hier</a>.<br><br></div><h3 class='boxfarbe4 inboxh'><a name='a10'></a>10 Spielclubs:</h3><div class='boxfarbe9 inboxd'><a name='a10-1'></a><b>10.1 Was bringt ein Stadion/Spielfeld</b> <a href='#top'><i>top</i></a><br>Mit dem Bau des Spielfeldes wird das Sportmanagement freigeschaltet <br />
und die Teilnahme an Sportarten ermöglicht. Sozusagen das Spiel im Spiel.<br />
<br><br></div><div class='boxfarbe11 inboxd'><a name='a10-2'></a><b>10.2 Welche Vorraussetzungen braucht es für eine Manschaft?</b> <a href='#top'><i>top</i></a><br>Du brauchst ausreichend Militär, da die Spieler aus dem Militär rekrutiert werden.<br />
Du brauchst ein Spielfeld/Stadion.<br><br></div><div class='boxfarbe9 inboxd'><a name='a10-3'></a><b>10.3 Welche Manschaften kann ich herausfordern?</b> <a href='#top'><i>top</i></a><br>Im Prinzip alle Mannschaften deiner Klasse, bis auf die Manschaften die gerade nicht herausgefordert werden dürfen.<br />
Gründe dafür, das Mannschaften nicht herausgefordert werden dürfen:<br />
-Die Manschaft hat vor weniger als drei Stunden bereits ein Auswärtsspiel bestritten<br />
-Eine der Manageroptionen greift, wie der Urlaub<br><br></div><div class='boxfarbe11 inboxd'><a name='a10-4'></a><b>10.4 Wodurch verbessert sich die Clubstärke meines Teams?</b> <a href='#top'><i>top</i></a><br>Die Clubstärke hängt von einigen Faktoren ab:<br />
-Das Training der Soldaten in deiner Provinz<br />
-Das Budget, das du für Training zur Verfügung stellst<br />
-Die Stadiongrösse<br />
-Manageroptionen, die greifen, wie das Trainingsspiel<br><br></div><div class='boxfarbe9 inboxd'><a name='a10-5'></a><b>10.5 Wozu soll ich mein Stadion ausbauen?</b> <a href='#top'><i>top</i></a><br>-Ein größeres Stadion fasst mehr Zuschauer (100 pro Stufe)<br />
-Die Anzahl Managementotionen die zur Verfügung stehen hängt mit der Größe des Stadions zusammen<br><br></div><div class='boxfarbe11 inboxd'><a name='a10-6'></a><b>10.6 Was macht das Publikum</b> <a href='#top'><i>top</i></a><br>Das Publikum zahlt Eintritt. Dieses Geld fließt dann in die Kasse deines Vereins.<br />
Beachte, dass die Einnahmen des Stadions durch die Zuschauer, <br />
die Stadionkosten, die Trainingskosten sowie die Gebühr für die Teilnahme<br />
an der Liga decken müssen (Gebühr wandert in den Preisgeldtopf)<br />
Wenn der Eintrittspreis zu hoch ist, kommt niemand mehr.<br />
<br />
Generell finden sich jedoch in größeren Provinzen immer mehr Leute, <br />
welche bereit sind die Eintrittspreise zu zahlen.<br><br></div><div class='boxfarbe9 inboxd'><a name='a10-7'></a><b>10.7 Wozu gibt es unterschiedliche Sportarten?</b> <a href='#top'><i>top</i></a><br>Weil jeder halt ein anderes Hobby Pflegt.<br />
Was es genau mit welcher Sportart auf sich hat, seht ihr in der Ligainfo.<br><br></div><div class='boxfarbe11 inboxd'><a name='a10-8'></a><b>10.8 Woraus ergibt sich die Spielstärke meines Clubs</b> <a href='#top'><i>top</i></a><br>Die Spielstärke hängt von der Clubstärke, Clubmoral und Clubfitness ab. Wobei jeder dieser 3 Teile sich gleich stark auswirkt.<br><br></div><div class='boxfarbe9 inboxd'><a name='a10-9'></a><b>10.9 Was hat es mit den verschiedenen Spieltaktiken auf sich?</b> <a href='#top'><i>top</i></a><br><b>Einsatz</b>: <br />
Mehr Einsatz erhöht die Teamstärke allerdings wird pro Spiel mehr Fitness benötigt.<br />
<br />
<b>Aggressivität</b>:<br />
Grössere Aggressivität erhöht auch die Teamstärke. Allerdings ist die Chance viel höher, dass sich ein Spieler verletzt. Man kann damit auch Spieler des gegnerischen Clubs verletzen.<br />
<br />
<b>Taktiken:</b>:<br />
Standard (völlig neutral)<br />
Passspiel (Bonus Angriff und Verteidigung, Malus im Mittelfeld)<br />
Konterspiel (Defensivspiel aber mit erhöhter Torwahrscheinlichkeit)<br />
Offensiv (Bonus Angriff, Malus Verteidigung)<br />
sehr Offensiv (Doppelbonus Angriff, Malus Mittelfeld und Verteidigung)<br />
Defensiv (Bonus Verteidigung, Malus Angriff)<br />
sehr Defensiv (Doppelbonus Verteidigung, Malus Mittelfeld und Angriff)<br />
Positionsspiel (Starkes Mittelfeld, Malus Verteidigung und Angriff)<br><br></div></div></BODY></HTML></BODY></HTML>