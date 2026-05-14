<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Horror Realm - Welcome to Darkness</title>
	
	<!-- Font Awesome untuk icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style type="text/css">
		/* Horror Theme Styles */
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		
		::selection {
			background-color: #8B0000;
			color: #1a1a1a;
		}
		
		::-moz-selection {
			background-color: #8B0000;
			color: #1a1a1a;
		}
		
		body {
			background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0d0d0d 100%);
			margin: 0;
			padding: 0;
			font-family: 'Courier New', 'Monaco', 'Monospace', 'Creepster', cursive;
			color: #d4d4d4;
			min-height: 100vh;
			position: relative;
			overflow-x: hidden;
		}
		
		/* Blood drip effect */
		body::before {
			content: '';
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: repeating-linear-gradient(
				0deg,
				rgba(139, 0, 0, 0.05) 0px,
				rgba(139, 0, 0, 0.05) 2px,
				transparent 2px,
				transparent 8px
			);
			pointer-events: none;
			z-index: 1;
		}
		
		/* Fog effect */
		body::after {
			content: '';
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: radial-gradient(circle at center, transparent 30%, rgba(0,0,0,0.8) 100%);
			pointer-events: none;
			z-index: 1;
		}
		
		/* Floating particles */
		@keyframes float {
			0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
			10% { opacity: 0.3; }
			90% { opacity: 0.3; }
			100% { transform: translateY(-100vh) translateX(50px); opacity: 0; }
		}
		
		.particle {
			position: fixed;
			bottom: -10px;
			color: #8B0000;
			font-size: 14px;
			animation: float linear infinite;
			pointer-events: none;
			z-index: 1;
		}
		
		a {
			color: #8B0000;
			background-color: transparent;
			font-weight: bold;
			text-decoration: none;
			transition: all 0.3s ease;
			position: relative;
		}
		
		a:hover {
			color: #ff0000;
			text-shadow: 0 0 10px rgba(139, 0, 0, 0.8);
			letter-spacing: 1px;
		}
		
		a::before {
			content: '[';
			position: absolute;
			left: -10px;
			opacity: 0;
			transition: all 0.3s ease;
		}
		
		a::after {
			content: ']';
			position: absolute;
			right: -10px;
			opacity: 0;
			transition: all 0.3s ease;
		}
		
		a:hover::before,
		a:hover::after {
			opacity: 1;
			left: -12px;
			right: -12px;
		}
		
		h1 {
			color: #8B0000;
			background: linear-gradient(135deg, #8B0000, #ff0000);
			-webkit-background-clip: text;
			background-clip: text;
			color: transparent;
			font-size: 32px;
			font-weight: bold;
			margin: 0 0 14px 0;
			padding: 14px 15px 10px 15px;
			text-transform: uppercase;
			letter-spacing: 3px;
			text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
			position: relative;
			animation: glitch 3s infinite;
		}
		
		@keyframes glitch {
			0%, 100% { transform: skew(0deg, 0deg); opacity: 1; }
			95% { transform: skew(0deg, 0deg); opacity: 1; }
			97% { transform: skew(2deg, 1deg); opacity: 0.8; }
			98% { transform: skew(-2deg, -1deg); opacity: 0.9; }
		}
		
		h1::before {
			content: '⚠️';
			position: absolute;
			left: -30px;
			top: 50%;
			transform: translateY(-50%);
			font-size: 24px;
			animation: pulse 1s infinite;
		}
		
		@keyframes pulse {
			0%, 100% { opacity: 1; transform: translateY(-50%) scale(1); }
			50% { opacity: 0.5; transform: translateY(-50%) scale(1.2); }
		}
		
		code {
			font-family: 'Courier New', monospace;
			font-size: 12px;
			background: rgba(139, 0, 0, 0.2);
			border: 1px solid #8B0000;
			color: #ff6666;
			display: block;
			margin: 14px 0;
			padding: 12px;
			border-radius: 5px;
			box-shadow: 0 0 10px rgba(139, 0, 0, 0.3);
			backdrop-filter: blur(5px);
		}
		
		#container {
			max-width: 800px;
			margin: 50px auto;
			position: relative;
			z-index: 2;
			animation: fadeInUp 1s ease-out;
		}
		
		@keyframes fadeInUp {
			from {
				opacity: 0;
				transform: translateY(30px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}
		
		#body {
			margin: 20px;
			padding: 20px;
			background: rgba(10, 10, 10, 0.8);
			border-radius: 15px;
			border: 1px solid #8B0000;
			box-shadow: 0 0 20px rgba(139, 0, 0, 0.5), inset 0 0 20px rgba(139, 0, 0, 0.1);
			backdrop-filter: blur(10px);
			position: relative;
			overflow: hidden;
		}
		
		#body::before {
			content: '💀';
			position: absolute;
			bottom: 10px;
			right: 10px;
			font-size: 50px;
			opacity: 0.1;
			animation: rotate 4s linear infinite;
		}
		
		@keyframes rotate {
			from { transform: rotate(0deg); }
			to { transform: rotate(360deg); }
		}
		
		p {
			margin: 0 0 15px;
			line-height: 1.8;
			font-size: 16px;
		}
		
		p.footer {
			text-align: center;
			font-size: 11px;
			border-top: 1px solid #8B0000;
			padding: 15px;
			margin: 20px 0 0 0;
			color: #666;
		}
		
		/* Glowing text effect */
		.glow {
			text-shadow: 0 0 5px #8B0000, 0 0 10px #8B0000, 0 0 20px #ff0000;
			animation: glowPulse 2s infinite;
		}
		
		@keyframes glowPulse {
			0%, 100% { text-shadow: 0 0 5px #8B0000, 0 0 10px #8B0000; }
			50% { text-shadow: 0 0 10px #ff0000, 0 0 20px #ff0000, 0 0 30px #ff0000; }
		}
		
		/* Horror icons */
		.horror-icon {
			display: inline-block;
			margin: 0 10px;
			font-size: 20px;
			animation: bounce 1s infinite;
		}
		
		@keyframes bounce {
			0%, 100% { transform: translateY(0); }
			50% { transform: translateY(-5px); }
		}
		
		/* Blood stain effect */
		.blood-stain {
			position: absolute;
			background: #8B0000;
			border-radius: 50%;
			filter: blur(20px);
			opacity: 0.1;
			z-index: 0;
		}
		
		/* Responsive design */
		@media (max-width: 768px) {
			#container {
				margin: 20px;
			}
			
			h1 {
				font-size: 24px;
			}
			
			h1::before {
				left: -20px;
				font-size: 18px;
			}
		}
	</style>
</head>
<body>

<!-- Floating particles -->
<script>
	// Create floating particles
	function createParticle() {
		const particle = document.createElement('div');
		particle.className = 'particle';
		const icons = ['💀', '👻', '🕷️', '🕸️', '⚰️', '🦇', '🔪', '🩸', '😱', '👁️'];
		particle.innerHTML = icons[Math.floor(Math.random() * icons.length)];
		particle.style.left = Math.random() * 100 + '%';
		particle.style.animationDuration = Math.random() * 5 + 3 + 's';
		particle.style.fontSize = Math.random() * 20 + 10 + 'px';
		particle.style.opacity = Math.random() * 0.5;
		document.body.appendChild(particle);
		
		setTimeout(() => {
			particle.remove();
		}, 8000);
	}
	
	// Create particles every 500ms
	setInterval(createParticle, 500);
	
	// Mouse follow effect
	document.addEventListener('mousemove', function(e) {
		const eye = document.querySelector('.follow-eye');
		if (eye) {
			const x = (e.clientX / window.innerWidth) * 100;
			const y = (e.clientY / window.innerHeight) * 100;
			eye.style.transform = `translate(${x/10}px, ${y/10}px)`;
		}
	});
</script>

<!-- Blood stains -->
<div class="blood-stain" style="top: 10%; left: 5%; width: 200px; height: 200px;"></div>
<div class="blood-stain" style="bottom: 20%; right: 10%; width: 300px; height: 300px;"></div>
<div class="blood-stain" style="top: 50%; right: 20%; width: 150px; height: 150px;"></div>

<div id="container">
	<div id="body">
		<h1>
			<i class="fas fa-skull horror-icon"></i>
			Welcome to the Dark Realm
			<i class="fas fa-ghost horror-icon"></i>
		</h1>
		
		<div style="text-align: center; margin: 20px 0;">
			<i class="fas fa-eye follow-eye" style="font-size: 40px; color: #8B0000; display: inline-block; transition: transform 0.1s;"></i>
		</div>
		
		<p>
			<i class="fas fa-dragon"></i> <strong class="glow">Halo, Saya Ragyl</strong> <i class="fas fa-dragon"></i>
		</p>
		
		<p>
			<i class="fas fa-hourglass-half"></i> Selamat datang di dimensi kegelapan... 
			Di sini, setiap bayangan menyimpan misteri, dan setiap bisikan angin membawa cerita horor.
		</p>
		
		<code>
			⚠️ [WARNING] ⚠️<br><br>
			> Sistem mendeteksi kehadiran entitas tak dikenal...<br>
			> Jangan berbalik jika mendengar suara di belakang Anda...<br>
			> Jam menunjukkan pukul 03:00 AM...<br>
			> Apakah Anda siap menjelajahi kegelapan?<br>
			> [INSERT COIN TO CONTINUE]
		</code>
		
		<p>
			<i class="fas fa-crown"></i> <strong>Fakta Menyeramkan:</strong> 
			Tahukah Anda? 80% orang merasakan sensasi diawasi saat membaca teks ini...
		</p>
		
		<p style="text-align: center;">
			<a href="#">
				<i class="fas fa-door-open"></i> Masuki Dunia Horor <i class="fas fa-arrow-right"></i>
			</a>
		</p>
		
		<p style="text-align: center; margin-top: 20px;">
			<small>
				<i class="fas fa-moon"></i> The Nightmare Begins Here <i class="fas fa-moon"></i>
			</small>
		</p>
		
		<p class="footer">
			<i class="fas fa-copyright"></i> 2024 | Dark Dimension | <i class="fas fa-skull"></i> Enter at your own risk <i class="fas fa-skull"></i>
		</p>
	</div>
</div>

</body>
</html>