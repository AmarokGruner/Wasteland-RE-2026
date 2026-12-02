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
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  '><script type="text/javascript">
<!--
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
<div class='title'>Bauholz <i>(ID: 67)</i></div><form action='' ENCTYPE='multipart/form-data' METHOD='POST'><table cellspacing='1' cellpadding='0' align='center' width='60%'><tr><td class='boxfarbe4 inboxh left'>Typ</td><td class='boxfarbe9 inboxd right'>Baurohstoff</td></tr><tr><td class='boxfarbe4 inboxh left'>Produktionswert</td><td class='boxfarbe9 inboxd right'>140</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Landtransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Wassertransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Lufttransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Folgende Gebäude verbrauchen Bauholz:</b></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=44'>Waffenschnitzerei</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=83'>Werkzeugmacher</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=92'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=117'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=118'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=142'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=171'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=247'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=261'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=292'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=364'>Möbelflechter</a></li></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Folgende Gebäude produzieren Bauholz:</b></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=15'>Holzfäller</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=90'>Edelholzfäller</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=363'>Tropenholzfäller</a></li></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Beschreibung: </b></td></tr><tr><td class='boxfarbe9 inboxd ' colspan='2' id='beschreibung'>Bauholz ist ein sehr vielseitiger Rohstoff, da es nicht nur als Baustoff, sondern auch als Grundlage für viele weitere Rohstoffproduktionen Verwendung findet.<br />
Die Bäume der Verbrannten Zone sind durch die Katastrophe stark angegriffen worden. Doch diejenigen, welche heute noch stehen, sowie deren Nachwuchs, sind von besonderer Größe und Stabilität, so dass das gewonnene Bauholz stets zu einen guten Preis verkauft werden kann.<div id='beschreibungtext' style='display:none;'>Bauholz ist ein sehr vielseitiger Rohstoff, da es nicht nur als Baustoff, sondern auch als Grundlage für viele weitere Rohstoffproduktionen Verwendung findet.<br />
Die Bäume der Verbrannten Zone sind durch die Katastrophe stark angegriffen worden. Doch diejenigen, welche heute noch stehen, sowie deren Nachwuchs, sind von besonderer Größe und Stabilität, so dass das gewonnene Bauholz stets zu einen guten Preis verkauft werden kann.</div></td></tr>		<script type="text/javascript">
		<!--
		function editbeschreibung() {
			var text = document.getElementById("beschreibungtext").innerHTML;
			text = text.replace(/<br>/g, "");
			var height = document.getElementById("beschreibung").offsetHeight;
			if(height < 20){height = 20;}
			var width = document.getElementById("beschreibung").offsetWidth;
			document.getElementById("beschreibung").innerHTML = '<textarea name=\'editbeschreibung\' class=\'formleft\' style=\'width:' + width + 'px;height:' + height + 'px;\'>' + text + '</textarea>';
			document.getElementById("aktion").innerHTML = '<input type=\'submit\' value=\'speichern\' class=\'formcenter\'>';
		}
		//-->
		</script>
		<tr><td class='boxfarbe4 inboxh left' colspan='2'><div class='textcenter'><a href='rohstoffevorschau.php?id=66'>vorheriger Rohstoff</a> / <a href='rohstoffelist.php'>Rohstoff Liste</a> / <a href='rohstoffevorschau.php?id=68'>nächster Rohstoff</a></div></td></tr></table></form></body></html></BODY></HTML>