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
<div class='title'>Steueramt <i>(ID: 172)</i></div><form action='' ENCTYPE='multipart/form-data' METHOD='POST'><table cellspacing='1' cellpadding='0' align='center' width='60%'><tr><td class='boxfarbe4 inboxh left'>Gebäudesymbol </td><td class='boxfarbe9 inboxd center'><img src='./gebpics/1/verwaltunggeld.png'></td></tr><tr><td class='boxfarbe4 inboxh left'>Gebäudebild</td><td class='boxfarbe9 inboxd center'><img src='/geb/1/g172_0r.png' border='0'></td></tr><tr><td class='boxfarbe4 inboxh left'>Kategorie</td><td class='boxfarbe9 inboxd right'>Speziell</td></tr><tr><td class='boxfarbe4 inboxh left'>Bautyp</td><td class='boxfarbe9 inboxd right'>Stadt</td></tr><tr><td class='boxfarbe4 inboxh left'>Ausbaubar</td><td class='boxfarbe9 inboxd right'>NEIN</td></tr><tr><td class='boxfarbe4 inboxh left'>Unique(einmalig)</td><td class='boxfarbe9 inboxd right'>JA (einmal pro Provinz)</td></tr><tr><td class='boxfarbe4 inboxh left'>Nur an Küste</td><td class='boxfarbe9 inboxd right'>NEIN</td></tr><tr><td class='boxfarbe4 inboxh left'>ist Feld</td><td class='boxfarbe9 inboxd right'>NEIN</td></tr><tr><td class='boxfarbe4 inboxh left'>Benötigtes Techlevel</td><td class='boxfarbe9 inboxd right'>40</td></tr><tr><td class='boxfarbe4 inboxh left'>Baukosten in Mips</td><td class='boxfarbe9 inboxd right'>15000</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Rohstoffbedarf Bau:</b></td></tr><tr><td class='boxfarbe6 inboxh left'><li><a href='rohstoffevorschau.php?id=4'>Stein</a></il></td><td class='boxfarbe9 inboxd inboxd right'>20</td></tr><tr><td class='boxfarbe6 inboxh left'><li><a href='rohstoffevorschau.php?id=67'>Bauholz</a></il></td><td class='boxfarbe9 inboxd inboxd right'>10</td></tr><tr><td class='boxfarbe4 inboxh left'>Energiebedarf</td><td class='boxfarbe9 inboxd right'>0</td></tr><tr><td class='boxfarbe4 inboxh left'>Arbeiter</td><td class='boxfarbe9 inboxd right'>20</td></tr><tr><td class='boxfarbe4 inboxh left'>Wohnraum</td><td class='boxfarbe9 inboxd right'>0</td></tr><tr><td class='boxfarbe4 inboxh left'>Lagerraumkapazität</td><td class='boxfarbe9 inboxd right'>0</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Effektivität bei Terrain:</b></td></tr><tr><td class='boxfarbe6 inboxh right'>100%</td><td class='boxfarbe9 inboxd inboxd left'><a href='terrainvorschau.php?id=30'>Brachfelsland(d)</a>, <a href='terrainvorschau.php?id=32'>Brachgebirge(d)</a>, <a href='terrainvorschau.php?id=31'>Brachhügel(d)</a>, <a href='terrainvorschau.php?id=29'>Brachland(d)</a>, <a href='terrainvorschau.php?id=12'>Dschungel(d)</a>, <a href='terrainvorschau.php?id=14'>Felsgebirge</a>, <a href='terrainvorschau.php?id=5'>Grasfelsland</a>, <a href='terrainvorschau.php?id=8'>Grasgebirge</a>, <a href='terrainvorschau.php?id=7'>Grashügel</a>, <a href='terrainvorschau.php?id=1'>Grasland</a>, <a href='terrainvorschau.php?id=27'>Grünfelsland</a>, <a href='terrainvorschau.php?id=25'>Grüngebirge</a>, <a href='terrainvorschau.php?id=23'>Grünhügel</a>, <a href='terrainvorschau.php?id=21'>Grünland</a>, <a href='terrainvorschau.php?id=39'>Hochnebelwald(d)</a>, <a href='terrainvorschau.php?id=34'>Pampa(d)</a>, <a href='terrainvorschau.php?id=40'>Pampafelsland(d)</a>, <a href='terrainvorschau.php?id=37'>Pampagebirge(d)</a>, <a href='terrainvorschau.php?id=38'>Plateau(d)</a>, <a href='terrainvorschau.php?id=36'>Regenwald</a>, <a href='terrainvorschau.php?id=13'>Sanddünen</a>, <a href='terrainvorschau.php?id=22'>Savanne</a>, <a href='terrainvorschau.php?id=28'>Savannenfelsland</a>, <a href='terrainvorschau.php?id=26'>Savannengebirge</a>, <a href='terrainvorschau.php?id=24'>Savannenhügel</a>, <a href='terrainvorschau.php?id=2'>Steppe</a>, <a href='terrainvorschau.php?id=20'>Steppfelsland</a>, <a href='terrainvorschau.php?id=18'>Steppgebirge</a>, <a href='terrainvorschau.php?id=17'>Stepphügel</a>, <a href='terrainvorschau.php?id=6'>Sumpfland</a>, <a href='terrainvorschau.php?id=11'>Tropensumpf</a>, <a href='terrainvorschau.php?id=4'>Wald</a>, <a href='terrainvorschau.php?id=41'>Weidefelsland(d)</a>, <a href='terrainvorschau.php?id=35'>Weideland(d)</a>, <a href='terrainvorschau.php?id=10'>Wüste</a>, <a href='terrainvorschau.php?id=19'>Ödfelsland(d)</a>, <a href='terrainvorschau.php?id=16'>Ödgebirge(d)</a>, <a href='terrainvorschau.php?id=15'>Ödhügel(d)</a>, <a href='terrainvorschau.php?id=3'>Ödland(d)</a></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Gebäudespezifische Eigenschaften:</b></td></tr><tr><td class='boxfarbe6 inboxh left'><li><a href='texthelp.php?gid=172&xwert=0&begriff=Steuerfunktion'>Steuerfunktion</a></li></td><td class='boxfarbe9 inboxd inboxd right'>0</td></tr><tr><td class='boxfarbe6 inboxh left'><li><a href='texthelp.php?gid=172&xwert=0&begriff=Bankfunktion'>Bankfunktion</a></li></td><td class='boxfarbe9 inboxd inboxd right'>0</td></tr><tr><td class='boxfarbe6 inboxh left'><li><a href='texthelp.php?gid=172&xwert=20&begriff=Gewerbepunkte'>Gewerbepunkte</a></li></td><td class='boxfarbe9 inboxd inboxd right'>20</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Beschreibung: </b></td></tr><tr><td class='boxfarbe9 inboxd ' colspan='2' id='beschreibung'>Da sind sie endlich! Die ersten Beamten der neuen Welt.<br />
Mit dem Steueramt legt der Staat den ersten großen Meilenstein im Punkte Verwaltung des Volksvermögens. Durch den Bau des Steueramt kann das Volk nun besteuert werden, es werden Löhne und Söldner bezahlt sowie andere Finanzregulierungsoptionen freigeschaltet.<br />
Diese Optionen bleiben deinem Staat auch dann noch erhalten, wenn das Gebäude anschließend wieder abgerissen wird.<br />
Zusätzlich schaltet das Steueramt aber auch die sog. Bankfunktion frei und bildet Gewerbepunkte. (Siehe Beschreibung Bankfunktion &amp; Gewerbepunkte)<br />
Bankfunktion und Gewerbepunkte jedoch gehen mit dem Abriss des Steueramtes verloren. Was bleibt, ist das Wissen um die Besteuerung des Volkes.<div id='beschreibungtext' style='display:none;'>Da sind sie endlich! Die ersten Beamten der neuen Welt.<br />
Mit dem Steueramt legt der Staat den ersten großen Meilenstein im Punkte Verwaltung des Volksvermögens. Durch den Bau des Steueramt kann das Volk nun besteuert werden, es werden Löhne und Söldner bezahlt sowie andere Finanzregulierungsoptionen freigeschaltet.<br />
Diese Optionen bleiben deinem Staat auch dann noch erhalten, wenn das Gebäude anschließend wieder abgerissen wird.<br />
Zusätzlich schaltet das Steueramt aber auch die sog. Bankfunktion frei und bildet Gewerbepunkte. (Siehe Beschreibung Bankfunktion &amp; Gewerbepunkte)<br />
Bankfunktion und Gewerbepunkte jedoch gehen mit dem Abriss des Steueramtes verloren. Was bleibt, ist das Wissen um die Besteuerung des Volkes.</div></td></tr>		<script type="text/javascript">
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
		function editsymbol() {
			document.getElementById("sym-row").style.display = '';			
			document.getElementById("ktext-row").style.display = '';			
			document.getElementById("save-row").style.display = '';			
		}
		function symchecked(val) {			
			document.getElementById(val).checked = true;
		}
		//-->
		</script>
		<tr><td class='boxfarbe4 inboxh left' colspan='2'><div class='textcenter'><a href='gebaeudevorschau.php?id=171'>vorheriges Gebäude</a> / <a href='gebaeudelist.php'>Gebäude Liste</a> / <a href='gebaeudevorschau.php?id=173'>nächstes Gebäude</a></div></td></tr></table></form></body></html></BODY></HTML>