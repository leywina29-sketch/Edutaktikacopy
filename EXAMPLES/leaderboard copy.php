<?php
    include 'header.php';

?>


<!-- Leaderboard for Kids - Example HTML & CSS -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Eduktaktika Leaderboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #cbdde9;
            font-family: 'Comic Neue', 'Comic Sans MS', cursive, sans-serif;
            margin: 0;
            padding: 0;
        }
        .leaderboard-container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(60,60,60,0.12);
            padding: 32px 24px 24px 24px;
        }
        .leaderboard-title {
            text-align: center;
            font-size: 2.5rem;
            color: #3f4d34;
            margin-bottom: 8px;
            letter-spacing: 2px;
        }
        .leaderboard-desc {
            text-align: center;
            color: #3f4d34;
            margin-bottom: 24px;
            font-size: 1.1rem;
        }
        .podium {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 32px;
            margin-bottom: 32px;
        }
        .podium-place {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        .podium-place .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 6px solid #eecb75;
            background: #f5bda8;
            object-fit: cover;
            margin-bottom: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .podium-place.gold .avatar { border-color: #ffd700; }
        .podium-place.silver .avatar { border-color: #b0c4de; }
        .podium-place.bronze .avatar { border-color: #cd7f32; }
        .podium-rank {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            background: #3f4d34;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            border: 3px solid #fff;
        }
        .podium-name {
            font-size: 1.1rem;
            font-weight: bold;
            color: #3f4d34;
        }
        .podium-score {
            font-size: 1rem;
            color: #eecb75;
            font-weight: bold;
        }
        .leaderboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .leaderboard-table th, .leaderboard-table td {
            text-align: center;
            padding: 12px 8px;
        }
        .leaderboard-table th {
            background: #c2cb96;
            color: #3f4d34;
            font-size: 1.1rem;
        }
        .leaderboard-table tr {
            transition: background 0.2s;
        }
        .leaderboard-table tr:hover {
            background: #f5bda8;
        }
        .leaderboard-table td {
            background: #fff;
            color: #3f4d34;
            font-size: 1rem;
        }
        .leaderboard-table .me {
            background: #eecb75 !important;
            font-weight: bold;
        }
        .avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #c2cb96;
            object-fit: cover;
            vertical-align: middle;
        }
        .pagination {
            text-align: center;
            margin-top: 12px;
        }
        .pagination button {
            background: #c2cb96;
            border: none;
            border-radius: 6px;
            padding: 6px 14px;
            margin: 0 2px;
            font-size: 1rem;
            color: #3f4d34;
            cursor: pointer;
            transition: background 0.2s;
        }
        .pagination button.active,
        .pagination button:hover {
            background: #eecb75;
        }
        /* Tooltip for interactivity */
        .tooltip {
            position: relative;
            display: inline-block;
        }
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: #3f4d34;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 6px 0;
            position: absolute;
            z-index: 1;
            bottom: 125%; left: 50%; transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="leaderboard-container">
        <div class="leaderboard-title">🌟 Student Leaderboard 🌟</div>
        <div class="leaderboard-desc">See who's on top this week! Play games, earn points, and climb the ranks!</div>
        <!-- Podium -->
        <div class="podium">
            <div class="podium-place silver">
                <div class="podium-rank">2</div>
                <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid2" class="avatar" alt="2nd Place">
                <div class="podium-name">Mia</div>
                <div class="podium-score">980 pts</div>
            </div>
            <div class="podium-place gold">
                <div class="podium-rank">1</div>
                <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid1" class="avatar" alt="1st Place">
                <div class="podium-name">Alex</div>
                <div class="podium-score">1050 pts</div>
            </div>
            <div class="podium-place bronze">
                <div class="podium-rank">3</div>
                <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid3" class="avatar" alt="3rd Place">
                <div class="podium-name">Sam</div>
                <div class="podium-score">950 pts</div>
            </div>
        </div>
        <!-- Leaderboard Table -->
        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Player</th>
                    <th>Points</th>
                    <th>Badges</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <span class="tooltip">
                            <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid1" class="avatar-small" alt="Alex">
                            Alex
                            <span class="tooltiptext">Top scorer!</span>
                        </span>
                    </td>
                    <td>1050</td>
                    <td>🏅🏅🏅</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <span class="tooltip">
                            <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid2" class="avatar-small" alt="Mia">
                            Mia
                            <span class="tooltiptext">Great job!</span>
                        </span>
                    </td>
                    <td>980</td>
                    <td>🏅🏅</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <span class="tooltip">
                            <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid3" class="avatar-small" alt="Sam">
                            Sam
                            <span class="tooltiptext">Keep it up!</span>
                        </span>
                    </td>
                    <td>950</td>
                    <td>🏅🏅</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>
                        <span class="tooltip">
                            <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Kid4" class="avatar-small" alt="You">
                            You
                            <span class="tooltiptext">That's you!</span>
                        </span>
                    </td>
                    <td>900</td>
                    <td>🏅</td>
                </tr>
                <!-- More rows as needed -->
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            <button>&lt; Prev</button>
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
            <button>Next &gt;</button>
        </div>
    </div>
</body>
</html>

<?php
    include 'footer.php';
?>
