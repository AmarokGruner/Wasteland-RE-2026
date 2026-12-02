<HTML><HEAD><LINK REL='Stylesheet' HREF='./style/top1.css'><LINK REL='icon' HREF='favicon.png' TYPE='image/png'>
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='pragma' content='no-cache'>
<meta http-equiv='vznm' content='0'>
<meta http-equiv='vzwl' content='0'>
<meta http-equiv='vzha' content=''>
<meta http-equiv='vzdi' content=''>
<meta http-equiv='vzmi' content='0'>
<meta http-equiv='content-language' content='de'>
<script language='JavaScript' type='text/javascript'>
		var aktiv = window.setInterval('callInterval()',10000); //10 Sekunden
		var counter = 0;
		var visibilityState;
		
		function callInterval() {
			counter = counter + 1;
			if(counter >= 18 || visibilityState == 'visible'){ //bei Inaktivem Fenster nur alle 3 Min
				callServer('alert.php?ayax=1&counter=' + counter);
				counter = 0;
			}
			//document.getElementById('debug').innerHTML = visibilityState;
		}
		function callServer(url) {


			var errorMessage = 'Verbindungsfehler';
			if (url != ""){

				try {
					req = new XMLHttpRequest(); /* e.g. Mozilla, Opera */
				} catch(e) {
					try {
						req = new ActiveXObject("Msxml2.XMLHTTP");  /* some versions IE */
					} catch (e) {
						try {
							req = new ActiveXObject("Microsoft.XMLHTTP");  /* some versions IE */
						} catch (e) {
							req = false;
						}
					}
				}
				req.onreadystatechange = function() {responseServer(errorMessage);};
				req.open("GET",url,true);

				req.send(null);
			}
		}
		function responseServer(pageElement, errorMessage) {


			if(req.readyState == 4) {
				if(req.status == 200) {

					document.getElementById('bodybereich').innerHTML = req.responseText;
				}
			}
		}		
		 
		function onVisibilityChange(){			
		 
			// IE10
			if(typeof document.visibilityState == "string")
				visibilityState = document.visibilityState;
			// Firefox
			else if(typeof document.mozVisibilityState == "string")
				visibilityState = document.mozVisibilityState;  
			// Chrome
			else if(typeof document.webkitVisibilityState == "string")
				visibilityState = document.webkitVisibilityState;			 

			if(visibilityState == 'visible'){ //Seite wieder im Vordergrund sofort aktualisieren
				callServer('alert.php?ayax=1');
				counter = 0;
			}
		}
		 
		// IE10
		if(typeof document.visibilityState == "string")
		  document.addEventListener("visibilitychange", onVisibilityChange, false);
		// Firefox
		else if(typeof document.mozVisibilityState == "string")
		  document.addEventListener("mozvisibilitychange", onVisibilityChange, false);
		// Chrome
		else if(typeof document.webkitVisibilityState == "string")
		  document.addEventListener("webkitvisibilitychange", onVisibilityChange, false);
		
		onVisibilityChange();
		
		</script>
<TITLE>Verbrannte Zone 3 - Alert</TITLE>
</HEAD>
<BODY leftmargin='0' topmargin='0' marginwidth='0' marginheight='0'><div id='bodybereich'><div id='debug' class='textcenter'></div>
<div class='textcenter'>
</div></div></BODY></HTML></BODY></HTML>