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
function openDirectHelp() {
    F1 = window.open("directhelp.php?site=gamelog", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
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
<div id='clickwindow' style='left:0px;top:0px;position:absolute;z-index:1500;display:none;'>
<table cellspacing='0' cellpadding='0' border='0'>
<tr style='line-height:0px;'>
<td style='line-height:0px;'>
<img id='pfeil' src='design/fr-ol-pfeil1.png' border='0' alt='back' style='cursor:pointer;' onclick="rePosition('clickwindow')" onmouseover="Pfeilover();" onmouseout="Pfeilout();"></td>
<td style='line-height:0px;background-image:url(design/fr-om.png); background-repeat:repeat-x; cursor:move; font-weight:bold; text-align:left; vertical-align:middle;' onmousedown="startDrag(document.getElementById('clickwindow'));">
<div class='textleft' style='width:200px;overflow:hidden;white-space:nowrap;' id='clickwindow-title'>Titel</div>
</td>
<td style='line-height:0px;'>
<img src='design/fr-x1.png' border='0' alt='close' style='cursor:pointer;' onclick="closeWindows('clickwindow')" onmouseover="this.src='design/fr-x2.png';" onmouseout="this.src='design/fr-x1.png';"></td>
</tr>
<tr>
<td style='background-image:url(design/fr-lm.png); background-repeat:repeat-y;'>
</td>
<td style='background-image:url(design/fr-m.png); background-repeat:repeat; text-align:left;'>
<div class='textleft' id='clickwindow-content' style='width:200px; height:200px; overflow:auto;'>Inhalt</div>
</td>
<td style='background-image:url(design/fr-rm.png); background-repeat:repeat-y; cursor:e-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 1);">
</td>
</tr>
<tr>
<td>
<img src='design/fr-ul.png' border='0' alt=''>
</td>
<td style='background-image:url(design/fr-um.png); background-repeat:repeat-x; cursor:s-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 2);">
</td>
<td style='background-image:url(design/fr-ur.png); background-repeat:no-repeat; cursor:se-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 3);">
</td>
</tr>
</table>
</div>
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><div class='title'>Game-Log</div><FORM ACTION='gamelog.php' METHOD=POST><div class='textcenter'><a href='javascript:openInfoBox("memberinfo.php?nix=null")' title='Memberfunktion! für Information hier klicken'><img style='margin-right:1px;margin-top:1px;padding:1px;border:1px solid;border-radius:4px;' onmouseover='this.src="/design/member-select.png"' onmouseout='this.src="/design/member.png"' border='0' src='/design/member.png' title='Memberfunktion! für Information hier klicken'></a> Gamelog durchsuchen: <input name='vergleich' value='' size='50' class='formleft'></div></FORM><table cellspacing='1' cellpadding='0' align='center'>
<tr><td class='boxfarbe4 inboxh left'>02.12.2026,15:49</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor42-19</b>(42/19)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.12.2026,15:48</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor42-19</b>(42/19)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.12.2026,20:39</td><td class='boxfarbe11 inboxd left'>Bau von Festigungsanlagen</td><td class='boxfarbe11 inboxd left'><span style='color:#0000ff;' class='konturwhite'><b>Erotikon Sechs</b>(22/29)</span> von <span style='color:#0000ff;' class='konturwhite'><b>Zaphod</b></span> wird nun von einem Steinwall umzäunt.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.12.2026,20:29</td><td class='boxfarbe9 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe9 inboxd left'><span style='color:#0000ff;' class='konturwhite'><b>Zaphod</b></span> hat die Provinz <span style='color:#0000ff;' class='konturwhite'><b>Erotikon Sechs</b>(22/29)</span> zur Stadt ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.12.2026,10:08</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#ed8422;' class='konturblack'><b>Seytan 23</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#ed8422;' class='konturblack'><b>kor32-26</b>(32/26)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.12.2026,10:08</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#aa0000;' class='konturwhite'><b>Grayson</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#aa0000;' class='konturwhite'><b>kor32-26</b>(32/26)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.11.2026,22:29</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#008f00;' class='konturwhite'><b>Newcastle</b>(17/12)</span> von <span style='color:#008f00;' class='konturwhite'><b>Michael</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.11.2026,21:09</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Die Brunnen in <span style='color:#0000ff;' class='konturwhite'><b>Fintelwudelwix</b>(23/23)</span> von <span style='color:#0000ff;' class='konturwhite'><b>Zaphod</b></span> sind erschöpft.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.11.2026,20:48</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> hat in <span style='color:#EE0000;' class='konturwhite'><b>Grímsvøtn</b>(13/18)</span> ein Kernkraftwerk errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.11.2026,20:34</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Verstrahlter Regen in <span style='color:#d025b1;' class='konturblack'><b>Mer Des Sans-nom</b>(45/26)</span> von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>29.11.2026,22:12</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#7288af;' class='konturblack'><b>kor15-15</b>(15/15)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.11.2026,00:43</td><td class='boxfarbe9 inboxd left'>Bau von Festigungsanlagen</td><td class='boxfarbe9 inboxd left'><span style='color:#0000ff;' class='konturwhite'><b>Traal</b>(22/27)</span> von <span style='color:#0000ff;' class='konturwhite'><b>Zaphod</b></span> wird nun von einem Steinwall umzäunt.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.11.2026,00:43</td><td class='boxfarbe11 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe11 inboxd left'><span style='color:#0000ff;' class='konturwhite'><b>Zaphod</b></span> hat die Provinz <span style='color:#0000ff;' class='konturwhite'><b>Traal</b>(22/27)</span> zur Stadt ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>27.11.2026,21:03</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Verstrahlter Regen in <span style='color:#aeacbf;' class='konturblack'><b>Taranis</b>(30/13)</span> von <span style='color:#aeacbf;' class='konturblack'><b>Lorban</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>27.11.2026,20:23</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>27.11.2026,20:21</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor41-20</b>(41/20)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>27.11.2026,07:02</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#EE0000;' class='konturwhite'><b>Grímsvøtn</b>(13/18)</span> von <span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>26.11.2026,07:33</td><td class='boxfarbe9 inboxd left'>Provinz Infos</td><td class='boxfarbe9 inboxd left'><span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> hat in <span style='color:#EE0000;' class='konturwhite'><b>Mørk</b>(12/15)</span> eine Kläranlage errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>25.11.2026,22:57</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#ff003f;' class='konturwhite'><b>Eferding</b>(46/14)</span> von <span style='color:#ff003f;' class='konturwhite'><b>Oxtorner</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>24.11.2026,23:03</td><td class='boxfarbe9 inboxd left'>Provinz Infos</td><td class='boxfarbe9 inboxd left'><span style='color:#0000FF;' class='konturwhite'><b>Julius</b></span> hat in <span style='color:#0000FF;' class='konturwhite'><b>Dune</b>(40/21)</span> ein Badehaus errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>23.11.2026,21:50</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Neue Grundwasservorkommen in <span style='color:#7288af;' class='konturblack'><b>Ekevo</b>(16/17)</span> von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span>  vermutet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>22.11.2026,19:37</td><td class='boxfarbe9 inboxd left'>Staatsformen</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Havelberg</b>(34/10)</span> wurde die Regierungsform in Technokratie geändert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>22.11.2026,12:35</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#008f00;' class='konturwhite'><b>Michael</b></span> hat in <span style='color:#008f00;' class='konturwhite'><b>Terra Nova</b>(20/14)</span> eine Grünanlage errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>22.11.2026,04:53</td><td class='boxfarbe9 inboxd left'>Provinz Infos</td><td class='boxfarbe9 inboxd left'><span style='color:#ff003f;' class='konturwhite'><b>Oxtorner</b></span> hat in <span style='color:#ff003f;' class='konturwhite'><b>Gobi</b>(44/14)</span> ein Badehaus errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>21.11.2026,23:22</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#aeacbf;' class='konturblack'><b>Lorban</b></span> hat in <span style='color:#aeacbf;' class='konturblack'><b>Grednea</b>(30/11)</span> eine Grünanlage errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>21.11.2026,15:56</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Verstrahlter Regen in <span style='color:#d025b1;' class='konturblack'><b>Freyas Königreich</b>(45/27)</span> von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>21.11.2026,15:16</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Neue Grundwasservorkommen in <span style='color:#EE0000;' class='konturwhite'><b>Port Isafjördur</b>(12/16)</span> von <span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span>  vermutet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,17:25</td><td class='boxfarbe9 inboxd left'>Bunker Öffnungen</td><td class='boxfarbe9 inboxd left'>Bunker 0064 wurde in <span style='color:#ff8929;' class='konturblack'><b>kor23-7(23-7)</b></span> unter der Führung von <span style='color:#ff8929;' class='konturblack'><b>Heinerwallace</b></span> geöffnet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,15:41</td><td class='boxfarbe11 inboxd left'>Staatsformen</td><td class='boxfarbe11 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Havelberg</b>(34/10)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,15:38</td><td class='boxfarbe9 inboxd left'>Staatsformen</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Nitzow</b>(34/11)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,15:34</td><td class='boxfarbe11 inboxd left'>Staatsformen</td><td class='boxfarbe11 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Sandige Enklave</b>(34/18)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,15:29</td><td class='boxfarbe9 inboxd left'>Staatsformen</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Enklave</b>(35/7)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,13:05</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor39-13</b>(39/13)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,09:56</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor41-20</b>(41/20)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>20.11.2026,09:56</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,21:18</td><td class='boxfarbe9 inboxd left'>Umbenennen von Provinzen</td><td class='boxfarbe9 inboxd left'><span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> hat Provinz <span style='color:#ff00ff;' class='konturblack'><b>Schokibrunnen</b>(36/27)</span> in <span style='color:#ff00ff;' class='konturblack'><b>Sweet Plains</b></span> umbenannt.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,14:30</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'>In <span style='color:#ed8422;' class='konturblack'><b>Strandbar</b>(35/30)</span> von <span style='color:#ed8422;' class='konturblack'><b>Seytan 23</b></span> können nun Luftschiffe landen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,14:30</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,08:36</td><td class='boxfarbe11 inboxd left'>Staatsformen</td><td class='boxfarbe11 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Sandau</b>(33/10)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,08:29</td><td class='boxfarbe9 inboxd left'>Staatsformen</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Wöplitz</b>(33/9)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,08:22</td><td class='boxfarbe11 inboxd left'>Staatsformen</td><td class='boxfarbe11 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>Kamern</b>(33/8)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>19.11.2026,08:16</td><td class='boxfarbe9 inboxd left'>Staatsformen</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>kor33-7</b>(33/7)</span> wurde die Regierung ausgesetzt, die Provinz versinkt in Anarchie.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>18.11.2026,21:56</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#aeacbf;' class='konturblack'><b>Epona</b>(29/12)</span> von <span style='color:#aeacbf;' class='konturblack'><b>Lorban</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>18.11.2026,08:58</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>17.11.2026,16:37</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>17.11.2026,16:36</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor41-20</b>(41/20)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>17.11.2026,07:35</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#EE0000;' class='konturwhite'><b>Birkken</b>(13/15)</span> von <span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>16.11.2026,19:10</td><td class='boxfarbe9 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe9 inboxd left'><span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> hat die Provinz <span style='color:#7FFF00;' class='konturblack'><b>Kamern</b>(33/8)</span> zur Ortschaft ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>16.11.2026,09:00</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'><span style='color:#ff00ff;' class='konturblack'><b>Schokibrunnen</b>(36/27)</span> von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> wurde von Grünland zu Savanne abgewertet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>16.11.2026,01:01</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Verstrahlter Regen in <span style='color:#7288af;' class='konturblack'><b>Ekevo</b>(16/17)</span> von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,20:30</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#0000FF;' class='konturwhite'><b>Julius</b></span> hat in <span style='color:#0000FF;' class='konturwhite'><b>Metropolis</b>(39/23)</span> ein Badehaus errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,14:33</td><td class='boxfarbe9 inboxd left'>Provinz wieder leer</td><td class='boxfarbe9 inboxd left'>Nach einem grossen Aufstand in der freien Provinz <span style='color:#;' class='konturwhite'><b>Sweet Home</b>(27/6)</span> gibt es keine Überlebenden mehr.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,14:09</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#008f00;' class='konturwhite'><b>Michael</b></span> hat in <span style='color:#008f00;' class='konturwhite'><b>Solaris</b>(18/11)</span> ein Kernkraftwerk errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,03:37</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor41-20</b>(41/20)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,03:33</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor41-20</b>(41/20)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,03:33</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor42-19</b>(42/19)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,03:33</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#d025b1;' class='konturblack'><b>kor42-19</b>(42/19)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>15.11.2026,03:32</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Ein Generalstreik in <span style='color:#551165;' class='konturwhite'><b>Karatas</b>(41/19)</span> von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> führt zu Produktionsausfällen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>14.11.2026,22:31</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Die anhaltende Trockenheit in <span style='color:#ae81ca;' class='konturblack'><b>Sanctum</b>(10/22)</span> von <span style='color:#ae81ca;' class='konturblack'><b>Myrami</b></span> führt zu einer Dürre.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>12.11.2026,13:20</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Neue Grundwasservorkommen in <span style='color:#551165;' class='konturwhite'><b>Kumluköy</b>(41/12)</span> von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span>  vermutet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>12.11.2026,09:46</td><td class='boxfarbe11 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe11 inboxd left'><span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat die Provinz <span style='color:#551165;' class='konturwhite'><b>Steinhausener Lager</b>(40/12)</span> zur Stadt ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>12.11.2026,09:41</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Ein Generalstreik in <span style='color:#551165;' class='konturwhite'><b>Steinhausener Lager</b>(40/12)</span> von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> führt zu Produktionsausfällen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>12.11.2026,08:28</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Die anhaltende Trockenheit in <span style='color:#ff00ff;' class='konturblack'><b>Schokibrunnen</b>(36/27)</span> von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> führt zu einer Dürre.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>12.11.2026,07:54</td><td class='boxfarbe9 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe9 inboxd left'><span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> hat die Provinz <span style='color:#ff00ff;' class='konturblack'><b>Fruchtquell</b>(35/25)</span> zur Siedlung ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>11.11.2026,22:53</td><td class='boxfarbe11 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe11 inboxd left'><span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat die Provinz <span style='color:#551165;' class='konturwhite'><b>Pilgerstätte</b>(36/13)</span> zur Stadt ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>10.11.2026,13:07</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Verstrahlter Regen in <span style='color:#d025b1;' class='konturblack'><b>Initium Novum Freyae</b>(39/26)</span> von <span style='color:#d025b1;' class='konturblack'><b>Freya</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>08.11.2026,21:42</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Die Brunnen in <span style='color:#7288af;' class='konturblack'><b>Ekevo</b>(16/17)</span> von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span> sind erschöpft.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>08.11.2026,17:06</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Die anhaltende Trockenheit in <span style='color:#EE0000;' class='konturwhite'><b>Stoneholm</b>(13/17)</span> von <span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> führt zu einer Dürre.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>06.11.2026,21:07</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#7288af;' class='konturblack'><b>kor16-14</b>(16/14)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>05.11.2026,22:26</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Die anhaltende Trockenheit in <span style='color:#008f00;' class='konturwhite'><b>Eureka</b>(18/13)</span> von <span style='color:#008f00;' class='konturwhite'><b>Michael</b></span> führt zu einer Dürre.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>05.11.2026,14:06</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#475625;' class='konturwhite'><b>Kokolores</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#475625;' class='konturwhite'><b>kor18-24</b>(18/24)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>04.11.2026,10:49</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#2c6a10;' class='konturwhite'><b>Dargoamarok</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#2c6a10;' class='konturwhite'><b>kor34-19</b>(34/19)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>04.11.2026,10:49</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#2c6a10;' class='konturwhite'><b>Dargoamarok</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#2c6a10;' class='konturwhite'><b>kor35-18</b>(35/18)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>04.11.2026,10:48</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#7FFF00;' class='konturblack'><b>kor35-18</b>(35/18)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>04.11.2026,10:48</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#7FFF00;' class='konturblack'><b>kor34-19</b>(34/19)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>04.11.2026,07:51</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Die Brunnen in <span style='color:#EE0000;' class='konturwhite'><b>Port Isafjördur</b>(12/16)</span> von <span style='color:#EE0000;' class='konturwhite'><b>Guanchenbob</b></span> sind erschöpft.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>03.11.2026,14:16</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#ff00ff;' class='konturblack'><b>Rebenstein</b>(36/26)</span> von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>03.11.2026,14:10</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#475625;' class='konturwhite'><b>Kokolores</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#475625;' class='konturwhite'><b>kor19-25</b>(19/25)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>03.11.2026,14:10</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#475625;' class='konturwhite'><b>Kokolores</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#475625;' class='konturwhite'><b>kor20-24</b>(20/24)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>03.11.2026,09:32</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Ein Generalstreik in <span style='color:#ed8422;' class='konturblack'><b>Koko-piri</b>(34/29)</span> von <span style='color:#ed8422;' class='konturblack'><b>Seytan 23</b></span> führt zu Produktionsausfällen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,22:10</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#551165;' class='konturwhite'><b>kor38-12</b>(38/12)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,21:21</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Ein Generalstreik in <span style='color:#551165;' class='konturwhite'><b>Steinhausener Lager</b>(40/12)</span> von <span style='color:#551165;' class='konturwhite'><b>Pactman</b></span> führt zu Produktionsausfällen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,21:04</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#7288af;' class='konturblack'><b>Wolfgar</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#7288af;' class='konturblack'><b>kor17-15</b>(17/15)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,20:10</td><td class='boxfarbe9 inboxd left'>Provinz Infos</td><td class='boxfarbe9 inboxd left'>In <span style='color:#7FFF00;' class='konturblack'><b>kor33-7</b>(33/7)</span> von <span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> können nun Luftschiffe landen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,16:32</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#aa0000;' class='konturwhite'><b>Radioactive</b>(31/26)</span> von <span style='color:#aa0000;' class='konturwhite'><b>Grayson</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>02.11.2026,00:06</td><td class='boxfarbe9 inboxd left'>Provinz Infos</td><td class='boxfarbe9 inboxd left'><span style='color:#ff003f;' class='konturwhite'><b>Oxtorner</b></span> hat in <span style='color:#ff003f;' class='konturwhite'><b>Gobi</b>(44/14)</span> ein Badehaus errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.11.2026,19:09</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#7FFF00;' class='konturblack'><b>kor34-19</b>(34/19)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.11.2026,19:09</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#7FFF00;' class='konturblack'><b>Acemcmuhl</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#7FFF00;' class='konturblack'><b>kor35-18</b>(35/18)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.11.2026,19:09</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#2c6a10;' class='konturwhite'><b>Dargoamarok</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#2c6a10;' class='konturwhite'><b>kor34-19</b>(34/19)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.11.2026,19:09</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#2c6a10;' class='konturwhite'><b>Dargoamarok</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#2c6a10;' class='konturwhite'><b>kor35-18</b>(35/18)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>01.11.2026,12:49</td><td class='boxfarbe11 inboxd left'>Provinz Infos</td><td class='boxfarbe11 inboxd left'><span style='color:#ff003f;' class='konturwhite'><b>Oxtorner</b></span> hat in <span style='color:#ff003f;' class='konturwhite'><b>Oxtorn</b>(49/15)</span> ein Badehaus errichtet.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>31.10.2026,19:31</td><td class='boxfarbe9 inboxd left'>Ausbauen von Provinzen</td><td class='boxfarbe9 inboxd left'><span style='color:#aeacbf;' class='konturblack'><b>Lorban</b></span> hat die Provinz <span style='color:#aeacbf;' class='konturblack'><b>Grednea</b>(30/11)</span> zur Stadt ausgebaut.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.10.2026,10:25</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Zu viel Feuchtigkeit in <span style='color:#0000FF;' class='konturwhite'><b>Thule</b>(41/23)</span> von <span style='color:#0000FF;' class='konturwhite'><b>Julius</b></span> in letzer Zeit haben zu Überschwemmungen in der Provinz geführt.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>30.10.2026,08:49</td><td class='boxfarbe9 inboxd left'>Feldkämpfe</td><td class='boxfarbe9 inboxd left'>Ein Generalstreik in <span style='color:#ed8422;' class='konturblack'><b>Strandbar</b>(35/30)</span> von <span style='color:#ed8422;' class='konturblack'><b>Seytan 23</b></span> führt zu Produktionsausfällen.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,19:36</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Verstrahlter Regen in <span style='color:#ff003f;' class='konturwhite'><b>Hochkönig</b>(49/14)</span> von <span style='color:#ff003f;' class='konturwhite'><b>Oxtorner</b></span> niedergegangen und hat den Boden verseucht.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,19:22</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#ff00ff;' class='konturblack'><b>kor36-28</b>(36/28)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,19:22</td><td class='boxfarbe11 inboxd left'>Kultur</td><td class='boxfarbe11 inboxd left'>Der kulturelle Einfluss von <span style='color:#ed8422;' class='konturblack'><b>Seytan 23</b></span> hat sich verringert und das Staatsgebiet um die Provinz <span style='color:#ed8422;' class='konturblack'><b>kor36-28</b>(36/28)</span> verkleinert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,19:21</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#ff00ff;' class='konturblack'><b>kor37-27</b>(37/27)</span> erweitert.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,14:53</td><td class='boxfarbe11 inboxd left'>Feldkämpfe</td><td class='boxfarbe11 inboxd left'>Die anhaltende Trockenheit in <span style='color:#ff00ff;' class='konturblack'><b>Schokibrunnen</b>(36/27)</span> von <span style='color:#ff00ff;' class='konturblack'><b>Tikefi</b></span> führt zu einer Dürre.</td></tr>
<tr><td class='boxfarbe4 inboxh left'>28.10.2026,13:41</td><td class='boxfarbe9 inboxd left'>Kultur</td><td class='boxfarbe9 inboxd left'>Der kulturelle Einfluss von <span style='color:#2c6a10;' class='konturwhite'><b>Dargoamarok</b></span> hat sich erhöht und das Staatsgebiet um die Provinz <span style='color:#2c6a10;' class='konturwhite'><b>kor35-18</b>(35/18)</span> erweitert.</td></tr>
<tr>	<td colspan='3' class='boxfarbe6 inboxh textsmall center'><i>	<a href='gamelog.php?site=2'>frühere Einträge</a>	</i></td></tr></table>
</BODY></HTML></body></html>

