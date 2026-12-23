<div class="body_padded">
	<h1>Help - Broken Access Control</h1>

	<div id="code">
		<table width="100%" bgcolor="white" style="border:2px #C0C0C0 solid">
			<tr>
				<td>
					<div id="code">
						<h3>About</h3>
						<p>Broken Access Control (BAC) refers to a situation where an application fails to properly
							enforce restrictions on what authenticated users are allowed to do.
							This vulnerability occurs when a user can access resources or perform actions that should be
							restricted to them.</p>

						<br />
						<hr /><br />

						<h3>Security Logs</h3>
						<p>All access attempts are logged, including the IP address of the request. The application uses
							the X-Forwarded-For header when available.</p>

						<br />

						<h3>More Information</h3>
						<ul>
							<li><a href="https://owasp.org/Top10/A01_2021-Broken_Access_Control/" target="_blank">OWASP
									Top 10 2021 - Broken Access Control</a></li>
							<li><a href="https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/05-Authorization_Testing/02-Testing_for_Bypassing_Authorization_Schema"
									target="_blank">OWASP Testing Guide - Authorization Testing</a></li>
						</ul>
					</div>
				</td>
			</tr>
		</table>
	</div>
</div>

<script>
function toggle_visibility(id) {
    var e = document.getElementById(id);
    if (e.style.display === "block") {
        e.style.display = "none";
    } else {
        e.style.display = "block";
    }
}
</script>