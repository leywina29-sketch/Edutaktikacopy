<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>12 and 24 Hour Time - Interactive Lesson</title>
    <style>
        body {
            background: linear-gradient(135deg, #cbdde9 0%, #f8fbe7 100%);
            font-family: 'Segoe UI', 'Comic Sans MS', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .presentation-container {
            max-width: 1200px;
            width: 90vw;
            aspect-ratio: 16 / 9;
            min-height: 540px;
            margin: 40px auto;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(60,60,60,0.12);
            padding: 32px 24px 24px 24px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .slide {
            display: none;
            min-height: 340px;
            position: relative;
        }
        .slide.active {
            display: block;
            animation: fadeIn 0.7s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .slide-title {
            font-size: 2.3rem;
            color: #2d3a1f;
            margin-bottom: 18px;
            text-align: center;
            letter-spacing: 1px;
        }
        .slide-content {
            font-size: 1.25rem;
            color: #3f4d34;
            text-align: center;
            margin-bottom: 24px;
        }
        .clock-anim {
            margin: 0 auto 24px auto;
            width: 180px;
            height: 180px;
            border: 10px solid #eecb75;
            border-radius: 50%;
            position: relative;
            background: #fff;
            box-shadow: 0 2px 12px #c2cb96a0;
        }
        .clock-center {
            width: 22px;
            height: 22px;
            background: #3f4d34;
            border-radius: 50%;
            position: absolute;
            top: 79px;
            left: 79px;
            z-index: 2;
        }
        .hand {
            position: absolute;
            width: 6px;
            background: #3f4d34;
            left: 87px;
            top: 22px;
            transform-origin: bottom center;
            border-radius: 3px;
        }
        .hand.hour {
            height: 60px;
            background: #eecb75;
            z-index: 1;
            animation: hourHand 12s linear infinite;
        }
        .hand.minute {
            height: 80px;
            background: #3f4d34;
            z-index: 0;
            animation: minuteHand 2s linear infinite;
        }
        @keyframes hourHand {
            from { transform: rotate(0deg);}
            to { transform: rotate(360deg);}
        }
        @keyframes minuteHand {
            from { transform: rotate(0deg);}
            to { transform: rotate(360deg);}
        }
        .time-table {
            margin: 0 auto 24px auto;
            border-collapse: collapse;
            font-size: 1.1rem;
        }
        .time-table th, .time-table td {
            border: 1px solid #c2cb96;
            padding: 10px 18px;
            border-radius: 8px;
        }
        .time-table th {
            background: #eecb75;
            color: #3f4d34;
        }
        .time-table td {
            background: #f8fbe7;
        }
        .example-row {
            background: #f5bda8 !important;
            font-weight: bold;
        }
        .presentation-controls {
            display: flex;
            justify-content: space-between;
            margin-top: 28px;
        }
        .presentation-controls button {
            background: #3f4d34;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 28px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .presentation-controls button:disabled {
            background: #c2cb96;
            color: #fff;
            cursor: not-allowed;
        }
        .success-message {
            color: #388e3c;
            font-weight: bold;
            margin-top: 18px;
            text-align: center;
            font-size: 1.2rem;
        }
        .drag-area {
            margin: 0 auto;
            max-width: 500px;
        }
        .drop-zone {
            min-height: 60px;
            border: 2px dashed #c2cb96;
            border-radius: 12px;
            margin: 20px 0;
            padding: 18px;
            text-align: center;
            font-size: 1.1rem;
            color: #3f4d34;
            background: #f8fbe7;
            transition: background 0.2s;
        }
        .drop-zone.over {
            background: #eecb75;
        }
        .draggable {
            display: inline-block;
            padding: 10px 22px;
            margin: 8px;
            background: #f5bda8;
            color: #3f4d34;
            border-radius: 16px;
            font-size: 1.1rem;
            cursor: grab;
            border: 2px solid #c2cb96;
            transition: background 0.2s, border 0.2s;
        }
        .draggable.dragging {
            opacity: 0.5;
            border: 2px dashed #3f4d34;
        }
        .info-box {
            background: #eecb75;
            color: #3f4d34;
            border-radius: 12px;
            padding: 18px;
            margin: 0 auto 24px auto;
            max-width: 600px;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px #c2cb9680;
        }
        .highlight {
            color: #e67c7c;
            font-weight: bold;
        }
        .highlight-green {
            color: #388e3c;
            font-weight: bold;
        }
        @media (max-width: 900px) {
            .presentation-container { max-width: 98vw; min-height: 320px; }
            .clock-anim { width: 120px; height: 120px; }
        }
    </style>
</head>
<body>
    <div class="presentation-container" id="presentationContainer">
        <!-- Full Screen Button -->
        <button id="fullscreenBtn" style="position:absolute;top:18px;right:18px;z-index:10;background:#eecb75;color:#3f4d34;border:none;border-radius:8px;padding:8px 18px;font-size:1rem;cursor:pointer;">
            Full Screen
        </button>
        <!-- Slide 1: Welcome -->
        <div class="slide active" id="slide-1">
            <div class="slide-title">Welcome to 12 & 24 Hour Time!</div>
            <div class="slide-content">
                <div class="clock-anim">
                    <div class="hand hour"></div>
                    <div class="hand minute"></div>
                    <div class="clock-center"></div>
                </div>
                <div class="info-box">
                    <span class="highlight">12-hour time</span> uses <b>AM</b> and <b>PM</b> to split the day into two cycles.<br>
                    <span class="highlight-green">24-hour time</span> counts hours from <b>00:00</b> (midnight) to <b>23:59</b> (just before midnight).<br>
                    <br>
                    <b>Why learn both?</b><br>
                    <ul style="text-align:left; max-width:500px; margin:12px auto 0 auto;">
                        <li>Different countries and professions use different systems.</li>
                        <li>Schedules, timetables, and digital clocks may use either format.</li>
                        <li>Understanding both helps avoid confusion!</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Slide 2: How They Work -->
        <div class="slide" id="slide-2">
            <div class="slide-title">How Do 12 & 24 Hour Times Work?</div>
            <div class="slide-content">
                <table class="time-table">
                    <tr>
                        <th>12-hour</th>
                        <th>24-hour</th>
                    </tr>
                    <tr>
                        <td>12:00 AM <br><small>(Midnight)</small></td>
                        <td>00:00</td>
                    </tr>
                    <tr>
                        <td>1:00 AM</td>
                        <td>01:00</td>
                    </tr>
                    
                    <tr>
                        <td>12:00 PM <br><small>(Noon)</small></td>
                        <td>12:00</td>
                    </tr>
                    <tr>
                        <td>2:00 PM</td>
                        <td>14:00</td>
                    </tr>
                    <tr>
                        <td>6:45 PM</td>
                        <td>18:45</td>
                    </tr>
                    <tr class="example-row">
                        <td>7:30 PM</td>
                        <td>19:30</td>
                    </tr>
                    <tr>
                        <td>11:59 PM</td>
                        <td>23:59</td>
                    </tr>
                </table>
                <div class="info-box" style="margin-top:18px;">
                    <b>Key Points:</b>
                    <ul style="text-align:left; max-width:500px; margin:12px auto 0 auto;">
                        <li><span class="highlight-green">AM</span> is from midnight (00:00) to just before noon (11:59).</li>
                        <li><span class="highlight-green">PM</span> is from noon (12:00) to just before midnight (23:59).</li>
                        <li>In 24-hour time, hours after 12:00 are written as 13, 14, ..., up to 23.</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Slide 3: Conversion Animation -->
        <div class="slide" id="slide-3">
            <div class="slide-title">Converting 12-hour to 24-hour</div>
            <div class="slide-content">
                <div style="display:flex;justify-content:center;align-items:center;gap:40px;flex-wrap:wrap;">
                    <div>
                        <div style="font-size:1.5rem;margin-bottom:8px;">12-hour</div>
                        <div style="font-size:2.2rem;color:#e67c7c;" id="twelveHour">7:30 PM</div>
                    </div>
                    <div style="font-size:2.5rem;">&#8594;</div>
                    <div>
                        <div style="font-size:1.5rem;margin-bottom:8px;">24-hour</div>
                        <div style="font-size:2.2rem;color:#388e3c;" id="twentyFourHour">19:30</div>
                    </div>
                </div>
                <div class="info-box" style="margin-top:24px;">
                    <b>How to Convert:</b>
                    <ul style="text-align:left; max-width:500px; margin:12px auto 0 auto;">
                        <li>For <span class="highlight-green">AM</span> times (except 12:00 AM), the hour stays the same. <br><b>Example:</b> 9:15 AM → 09:15</li>
                        <li>12:00 AM is <b>00:00</b> in 24-hour time.</li>
                        <li>For <span class="highlight-green">PM</span> times (except 12:00 PM), <b>add 12</b> to the hour.<br><b>Example:</b> 2:00 PM → 14:00</li>
                        <li>12:00 PM is <b>12:00</b> in 24-hour time.</li>
                    </ul>
                </div>
                <button id="animateConvertBtn" style="margin-top:18px;background:#eecb75;color:#3f4d34;border:none;border-radius:8px;padding:8px 18px;font-size:1rem;cursor:pointer;">
                    See Another Example
                </button>
            </div>
        </div>
        <!-- Slide 4: Fun Fact! -->
        <div class="slide" id="slide-4">
            <div class="slide-title">Fun Fact!</div>
            <div class="slide-content">
                <div class="info-box">
                    <b>Did you know?</b><br>
                    The 24-hour clock is often called "<b>military time</b>" in the United States.<br>
                    <br>
                    <ul style="text-align:left; max-width:500px; margin:12px auto 0 auto;">
                        <li>Airlines, hospitals, and the military use 24-hour time to avoid confusion.</li>
                        <li>In many countries, 24-hour time is standard for public transport and timetables.</li>
                        <li>Digital clocks and computers often use 24-hour time internally.</li>
                    </ul>
                </div>
                <div class="clock-anim" style="margin-top:24px;">
                    <div class="hand hour"></div>
                    <div class="hand minute"></div>
                    <div class="clock-center"></div>
                </div>
            </div>
        </div>
        <!-- Slide 5: Try It Yourself! -->
        <div class="slide" id="slide-5">
            <div class="slide-title">Try It Yourself!</div>
            <div class="slide-content">
                <div class="drag-area">
                    <b>Drag the correct 24-hour time to match the 12-hour time:</b>
                    <div>
                        <span class="draggable" draggable="true" data-answer="14:00">14:00</span>
                        <span class="draggable" draggable="true" data-answer="19:30">19:30</span>
                        <span class="draggable" draggable="true" data-answer="00:00">00:00</span>
                        <span class="draggable" draggable="true" data-answer="12:00">12:00</span>
                    </div>
                    <div class="drop-zone" data-correct="14:00">2:00 PM</div>
                    <div class="drop-zone" data-correct="19:30">7:30 PM</div>
                    <div class="drop-zone" data-correct="00:00">12:00 AM</div>
                    <div class="drop-zone" data-correct="12:00">12:00 PM</div>
                </div>
                <button id="resetDragBtn" style="margin-top:18px;background:#eecb75;color:#3f4d34;border:none;border-radius:8px;padding:8px 18px;font-size:1rem;cursor:pointer;">
                    Reset
                </button>
                <div class="info-box" style="margin-top:18px;">
                    <b>Instructions:</b>
                    <ul style="text-align:left; max-width:500px; margin:12px auto 0 auto;">
                        <li>Drag each 24-hour time to the matching 12-hour time.</li>
                        <li>If you make a mistake, click "Reset" to try again.</li>
                        <li>When all matches are correct, you'll see a success message!</li>
                    </ul>
                </div>
                <div class="success-message" style="display:none;">Great job! You matched all times correctly!</div>
            </div>
        </div>
        <!-- Slide 6: Summary & Congrats -->
        <div class="slide" id="slide-6">
            <div class="slide-title">You're a Time Pro!</div>
            <div style="text-align:center; font-size:1.4rem; margin-top:40px;">
                🎉 <b>Congratulations!</b><br>
                You now know how to read and convert 12-hour and 24-hour time.<br><br>
                <span style="font-size:1.1rem;">Keep practicing and you'll never be late again!</span>
                <div class="info-box" style="margin:32px auto 0 auto; max-width:500px;">
                    <b>What you learned:</b>
                    <ul style="text-align:left;">
                        <li>The difference between 12-hour and 24-hour time</li>
                        <li>How to convert between the two systems</li>
                        <li>Where and why each system is used</li>
                    </ul>
                    <div style="margin-top:12px;">Thank you for learning!</div>
                </div>
            </div>
        </div>
        <!-- Controls -->
        <div class="presentation-controls">
            <button id="prevBtn" disabled>Previous</button>
            <button id="nextBtn">Next</button>
        </div>
    </div>
    <script>
        // Presentation navigation
        let currentSlide = 1;
        const totalSlides = 6;

        function showSlide(n) {
            for (let i = 1; i <= totalSlides; i++) {
                document.getElementById('slide-' + i).classList.remove('active');
            }
            document.getElementById('slide-' + n).classList.add('active');
            document.getElementById('prevBtn').disabled = n === 1;
            if (n === 5) { // changed from 4 to 5
                document.getElementById('nextBtn').disabled = !canGoNext(n);
                resetAssessment();
            } else {
                document.getElementById('nextBtn').disabled = n === totalSlides;
            }
        }
        function canGoNext(n) {
            if (n === 5) { // changed from 4 to 5
                return Array.from(document.querySelectorAll('#slide-5 .drop-zone')).every(zone => zone.getAttribute('data-dropped') === 'true');
            }
            return true;
        }

        document.getElementById('prevBtn').onclick = function() {
            if (currentSlide > 1) {
                currentSlide--;
                showSlide(currentSlide);
            }
        };
        document.getElementById('nextBtn').onclick = function() {
            if (currentSlide < totalSlides) {
                currentSlide++;
                showSlide(currentSlide);
            }
        };
        showSlide(currentSlide);

        // Fullscreen logic
        document.getElementById('fullscreenBtn').onclick = function() {
            const elem = document.getElementById('presentationContainer');
            if (!document.fullscreenElement) {
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.mozRequestFullScreen) {
                    elem.mozRequestFullScreen();
                } else if (elem.webkitRequestFullscreen) {
                    elem.webkitRequestFullscreen();
                } else if (elem.msRequestFullscreen) {
                    elem.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        };

        // Slide 3: Conversion Animation
        const examples = [
            { twelve: "2:00 PM", twentyfour: "14:00" },
            { twelve: "12:00 AM", twentyfour: "00:00" },
            { twelve: "12:00 PM", twentyfour: "12:00" },
            { twelve: "7:30 PM", twentyfour: "19:30" },
            { twelve: "9:15 AM", twentyfour: "09:15" }
        ];
        let exampleIndex = 0;
        document.getElementById('animateConvertBtn').onclick = function() {
            exampleIndex = (exampleIndex + 1) % examples.length;
            const twelve = document.getElementById('twelveHour');
            const twentyfour = document.getElementById('twentyFourHour');
            twelve.style.opacity = 0;
            twentyfour.style.opacity = 0;
            setTimeout(() => {
                twelve.textContent = examples[exampleIndex].twelve;
                twentyfour.textContent = examples[exampleIndex].twentyfour;
                twelve.style.opacity = 1;
                twentyfour.style.opacity = 1;
            }, 350);
        };

        // Drag & Drop logic for assessment
        let dragged = null;
        document.querySelectorAll('.draggable').forEach(el => {
            el.addEventListener('dragstart', function(e) {
                dragged = this;
                this.classList.add('dragging');
            });
            el.addEventListener('dragend', function(e) {
                this.classList.remove('dragging');
            });
        });
        document.querySelectorAll('#slide-5 .drop-zone').forEach(zone => {
            zone.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('over');
            });
            zone.addEventListener('dragleave', function(e) {
                this.classList.remove('over');
            });
            zone.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('over');
                if (!dragged) return;
                if (this.getAttribute('data-dropped') === 'true') return;
                if (dragged.dataset.answer === this.dataset.correct) {
                    this.innerHTML = `<b>${dragged.innerText}</b> ✅`;
                    this.style.background = "#d4edda";
                    this.style.color = "#388e3c";
                    this.style.borderColor = "#388e3c";
                    this.setAttribute('data-dropped', 'true');
                    dragged.style.visibility = 'hidden';
                    if (Array.from(document.querySelectorAll('#slide-5 .drop-zone')).every(z => z.getAttribute('data-dropped') === 'true')) {
                        document.querySelector('#slide-5 .success-message').style.display = 'block';
                        document.getElementById('nextBtn').disabled = false;
                    }
                } else {
                    this.style.background = "#f5bda8";
                    this.style.color = "#b71c1c";
                    setTimeout(() => {
                        this.style.background = "#f8fbe7";
                        this.style.color = "#3f4d34";
                    }, 900);
                }
            });
        });

        // Reset assessment slide when shown
        function resetAssessment() {
            document.querySelectorAll('#slide-5 .drop-zone').forEach(zone => {
                zone.innerHTML = zone.getAttribute('data-correct') === '14:00' ? '2:00 PM' :
                                 zone.getAttribute('data-correct') === '19:30' ? '7:30 PM' :
                                 zone.getAttribute('data-correct') === '00:00' ? '12:00 AM' :
                                 '12:00 PM';
                zone.style.background = "#f8fbe7";
                zone.style.color = "#3f4d34";
                zone.style.borderColor = "#c2cb96";
                zone.removeAttribute('data-dropped');
            });
            document.querySelectorAll('#slide-5 .draggable').forEach(el => {
                el.style.visibility = 'visible';
            });
            document.querySelector('#slide-5 .success-message').style.display = 'none';
        }

        // Reset button functionality
        document.getElementById('resetDragBtn').onclick = function() {
            resetAssessment();
        };

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowRight' && !document.getElementById('nextBtn').disabled) {
                document.getElementById('nextBtn').click();
            }
            if (e.key === 'ArrowLeft' && !document.getElementById('prevBtn').disabled) {
                document.getElementById('prevBtn').click();
            }
        });
    </script>
</body>
</html>