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
<div class='title'>Handel Vorort</div>
	<script type="text/javascript">
	<!--

	// color
	var classActiv = "boxfarbe9";
	var classInactiv = "boxfarbe4";

	function switchTradingList()
	{
		// die farbe des switch buttons entscheidet über aktiv oder nicht aktiv
		//node.classList.contains("catBut")
		var buttonClassList = document.getElementById("switchTraidingListButton").classList;

		var rows = document.getElementById("tradingTableBody").getElementsByTagName("tr");
		for (var i=0; i<rows.length-1; i++)
		{
			// k input fields
//			var kInput = rows[i].getElementsByTagName("td")[4].getElementsByTagName("input");
			var tdInRoute = rows[i].getElementsByTagName("td")[2].innerHTML;
//			var tdKmax = rows[i].getElementsByTagName("td")[3].innerHTML;
			var tdKmax = rows[i].getElementsByTagName("td")[3].innerHTML;
			var tdVmax = rows[i].getElementsByTagName("td")[9].innerHTML;
			
			// zeilen, die weder einen wert für verkauf noch einkauf haben ausblenden
			if ((tdInRoute=="0" && tdKmax=="0") || (tdInRoute=="0" && tdKmax=="") || (tdKmax=="0" && tdVmax=="0"))
			{
				if (buttonClassList.contains(classActiv))
				{
					//rows[i].style.backgroundColor = "red";
					//rows[i].getElementsByTagName("td")[1].innerHTML = tdInRoute + "|" + tdKmax;
					rows[i].style.display = "none";
				}
				else
				{
					rows[i].style.display = "";
				}
			}
		}
		// navi
		if (buttonClassList.contains(classActiv))
		{
			buttonClassList.add(classInactiv);
			buttonClassList.remove(classActiv);
		}
		else
		{
			buttonClassList.add(classActiv);
			buttonClassList.remove(classInactiv);
		}
		
	}
	
	function calcline(id) {
		//alert('test');
		
		
		var calcvalue = 0; 
		if (document.getElementById('kaufmenge' + id) ){
			var calcvalue = calcvalue + document.getElementById('kaufpreis' + id).innerHTML * document.getElementById('kaufmenge' + id).value;
		}
		
		if (document.getElementById('verkaufmenge' + id) ){
			var calcvalue = calcvalue - document.getElementById('verkaufpreis' + id).innerHTML * document.getElementById('verkaufmenge' + id).value;
		}
		
		if(calcvalue != 0){
			document.getElementById('output' + id).innerHTML = calcvalue;
		}
		else{
			document.getElementById('output' + id).innerHTML = '';
		}
		
		calctotal();
	}
	function calctotal() {		
		posmax = document.getElementById('tradetable').rows.length - 6; //5 sonstige Zeilen start bei 0
		var calcvalue = 0;
		
		var i=0;
		for (i = 0; i <= posmax; i++)
		{			
			calcvalue = calcvalue + parseInt(document.getElementById('output' + i).innerHTML * 1);
		}
		
		if(calcvalue != 0){
			document.getElementById('outputtotal').innerHTML = calcvalue;
		}
		else{
			document.getElementById('outputtotal').innerHTML = '';
		}		
	}
	function startcalc() {	
		posmax = document.getElementById('tradetable').rows.length - 6; //5 sonstige Zeilen start bei 0
		
		var i=0;
		for (i = 0; i <= posmax; i++)
		{			
			var calcvalue = 0; 
			if (document.getElementById('kaufmenge' + i) ){
				var calcvalue = calcvalue + document.getElementById('kaufpreis' + i).innerHTML * document.getElementById('kaufmenge' + i).value;
			}
			
			if (document.getElementById('verkaufmenge' + i) ){
				var calcvalue = calcvalue - document.getElementById('verkaufpreis' + i).innerHTML * document.getElementById('verkaufmenge' + i).value;
			}
			
			if(calcvalue != 0){
				document.getElementById('output' + i).innerHTML = calcvalue;
			}
			else{
				document.getElementById('output' + i).innerHTML = '';
			}
		}		
		calctotal();				
	}
	startcalc();
	//-->
	</script>
	</BODY></HTML></BODY></HTML>