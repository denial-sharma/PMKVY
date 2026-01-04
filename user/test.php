<script>
function checkRD() {
    fetch("http://127.0.0.1:11100/rd/info")
        .then(res => res.text())
        .then(data => {
            console.log("RD Service Info:", data);
        })
        .catch(err => {
            alert("IriTech RD Service not running");
        });
}
</script>

<button onclick="checkRD()">Check RD Service</button>
<textarea id="pid" name="pid" hidden></textarea>
<button onclick="captureIris()">Capture Iris</button>


<form method="POST" action="verify.php">
    <textarea name="piddata" id="pid"></textarea>
    <button type="submit">Submit</button>
</form>


<script>
    function captureIris() {
    let pidOptions = `
<CaptureOptions>
    <Opts fCount="0" fType="0"
          iCount="2" iType="0"
          pCount="0" pType="0"
          format="0"
          pidVer="2.0"
          timeout="10000"
          env="P"
          wadh=""
          posh="UNKNOWN"/>
</CaptureOptions>`;

    fetch("http://127.0.0.1:11100/rd/capture", {
        method: "POST",
        headers: {
            "Content-Type": "text/xml"
        },
        body: pidOptions
    })
    .then(res => res.text())
    .then(pidData => {
        document.getElementById("pid").value = pidData;
    })
    .catch(err => {
        alert("Capture failed");
    });
}

</script>