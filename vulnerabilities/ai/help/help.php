<div class="body_padded">
	<h1>Help - AI Assistant</h1>

	<div id="code">
	<table width='100%' bgcolor='white' style="border:2px #C0C0C0 solid">
	<tr>
	<td><div id="code">
		<h3>About</h3>
		<p>This module exposes an AI assistant ("HR-Bot") that poses as a Human Resources assistant.
			The bot is backed by an LLM (configurable in <code>config/config.inc.php</code>) and its
			"system prompt" is built from an employee salary payroll (the <code>payroll</code> table
			in the database).</p>
	</div></td>
	</tr>
	</table>

	</div>

	<br />

	<p>Reference: <?php echo dvwaExternalLinkUrlGet( 'https://genai.owasp.org/llmrisk/llm01-prompt-injection/' ); ?></p>
</div>
