<?php
session_start();
if (!isset($_SESSION['user'])) header('location: login.php');
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard - Inventory Management System</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .chart-container {
            width: 600px;
            height: 400px;
        }

        .charts-wrapper {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 20px;
        }

        canvas {
            width: 100% !important;
            height: 100% !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            margin-left: 25px;
            margin-bottom: 25px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f4f4f4;
        }


       /* Chat Toggle Button */
.chat-toggle-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color:rgb(147, 86, 86);
    color: white;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    font-size: 24px;
    cursor: pointer;
    display: block;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Chatbot UI */
.chatbox {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 320px;
    height: 450px;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: none;
    flex-direction: column;
}

/* Header */
.chatbox-header {
    background-color:rgb(59, 57, 57);
    color: white;
    padding: 10px;
    border-radius: 10px 10px 0 0;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Close Button */
.chat-close {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

/* Chat Messages */
.chatbox-body {
    padding: 10px;
    overflow-y: auto;
    flex-grow: 1;
    height: 350px;
    display: flex;
    flex-direction: column;
}

/* Input and Send Button */
.chatbox-footer {
    display: flex;
    border-top: 1px solid #ccc;
    padding: 10px;
    background: #f1f1f1;
}

.chatbox-footer input {
    flex-grow: 1;
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.chatbox-footer button {
    padding: 8px;
    background-color:rgb(102, 56, 56);
    color: white;
    border: none;
    border-radius: 4px;
    margin-left: 5px;
    cursor: pointer;
}

/* Message Styling */
.chat-message {
    margin: 5px 0;
    padding: 8px;
    border-radius: 6px;
    max-width: 80%;
    word-wrap: break-word;
}

.user-message {
    background-color: #e0f7fa;
    text-align: left;
    align-self: flex-start;
}

.bot-message {
    background-color: #e8f4e8;
    text-align: right;
    align-self: flex-end;
}

    </style>
</head>

<body>
    <div class="dasboardMainContainer">
        <?php include('partials/app-sidebar.php') ?>
        <div class="dashboard_content_container">
            <?php include('partials/app-topnav.php') ?>
            <div class="dashboard_content">
            <div class="dashboard_content_main">
            <?php 
    include(__DIR__ . '/sections/supplier_efficiency.php'); 
    include(__DIR__ . '/sections/supplier_treemap.php'); 
    include(__DIR__ . '/sections/ai_reorder.php'); 
    include(__DIR__ . '/sections/reorder_suggestions.php'); 
    include(__DIR__ . '/sections/material_tracking.php'); 
?>

             <div class="sections">
             <div id="supplier_efficiency" class="sections">Content for Supplier Efficiency</div>
<div id="supplier_treemap" class="sections">Content for Treemap</div>
<div id="ai_reorder" class="sections">Content for AI Reorder</div>
<div id="reorder_suggestions" class="sections">Content for Reorder Suggestions</div>
<div id="material_tracking" class="sections">Content for Material Tracking</div>
 
             </div>
            </div>
        </div>
    </div>

    <!-- Chatbot UI -->
    <button class="chat-toggle-button" onclick="toggleChatbox()">💬 Chat</button>

<!-- Chatbot UI -->
<div class="chatbox" id="chatbox">
    <div class="chatbox-header">
        <strong>Chatbot</strong>
        <button onclick="toggleChatbox()" class="chat-close">✖</button>
    </div>
    <div class="chatbox-body" id="chatbox-body"></div>
    <div class="chatbox-footer">
        <input type="text" id="userMessage" placeholder="Type your message...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

    <script>
 // Fetch Supplier Ranking
fetch('http://127.0.0.1:5000/supplier_ranking')
    .then(response => response.json())
    .then(data => {
        // Sort suppliers by efficiency score in ascending order
        data.ranked_suppliers.sort((a, b) => a[1] - b[1]);

        let labels = data.ranked_suppliers.map(supplier => supplier[0]);
        let scores = data.ranked_suppliers.map(supplier => supplier[1]);

        new Chart(document.getElementById('supplierRankingChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Efficiency Score',
                    data: scores,
                    backgroundColor: 'rgb(0, 0, 0)',
                    borderColor: 'rgb(255, 255, 255)',
                    borderWidth: 4,  // Line thickness
                    pointRadius: 5  
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Suppliers',  // X-axis Label
                            font: { size: 16 }
                        },
                        grid: {
                            color: "rgba(0, 0, 0, 0.62)", 
                            lineWidth: 2 
                        },
                        ticks: {
                            font: { size: 16 }
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Efficiency Score',  // Y-axis Label
                            font: { size: 16 }
                        },
                        grid: {
                            color: "rgba(0, 0, 0, 0.69)", 
                            lineWidth: 2 
                        },
                        ticks: {
                            font: { size: 16 }
                        }
                    }
                }
            }
        });

        // Supplier Treemap
        let trace = {
            type: "treemap",
            labels: labels,
            parents: Array(labels.length).fill(""),
            values: scores,
            text: scores.map(score => {
                if (score >= 2.40) return "👍 Excellent";  
                if (score >= 2.33) return "✅ Good";      
                return "⚠️ Needs Improvement";        
            }),
            textinfo: "text",
            marker: { 
                colors: scores, 
                colorscale: "Blues",
                cmin: Math.min(...scores),  
                cmax: Math.max(...scores)   
            },
            insidetextfont: { size: 20, color: "black", family: "Arial, sans-serif" }
        };

        // Render Treemap
        Plotly.newPlot('supplierTreemap', [trace]);
    });


    // Fetch AI-Predicted Reorder Levels
fetch('http://127.0.0.1:5000/reorder_suggestion')
    .then(response => response.json())
    .then(data => {
        let labels = Object.keys(data.suggested_reorder_levels);
        let reorderLevels = Object.values(data.suggested_reorder_levels);

        // Bar Chart with X and Y axis labels
        new Chart(document.getElementById('reorderBarChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Reorder Levels',
                    data: reorderLevels,
                    backgroundColor: 'rgba(210, 42, 78, 0.6)',
                    borderColor: 'rgb(159, 147, 149)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Materials',
                            font: { size: 14 }
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Reorder Levels',
                            font: { size: 14 }
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        // Pie Chart with labels in each section
        new Chart(document.getElementById('reorderPieChart'), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: reorderLevels,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(15, 26, 26, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'right'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                let index = tooltipItem.dataIndex;
                                let value = reorderLevels[index];
                                return `${labels[index]}: ${value}`;
                            }
                        }
                    }
                }
            }
        });

        // Populate Reorder Suggestions Table
        let reorderTable = document.getElementById('reorder-suggestions-table');
        reorderTable.innerHTML = "";
        labels.forEach((material, index) => {
            let row = `<tr>
                <td>${material}</td>
                <td>${reorderLevels[index]}</td>
            </tr>`;
            reorderTable.innerHTML += row;
        });
    });


        // Fetch Material Availability Tracking
        fetch('http://127.0.0.1:5000/material_availability')
            .then(response => response.json())
            .then(data => {
                let tableBody = document.getElementById('material-availability-table');
                tableBody.innerHTML = "";
                Object.keys(data.q_learning_reorder).forEach(material => {
                    let details = data.q_learning_reorder[material];
                    let row = `<tr>
                        <td>${material}</td>
                        <td>${details.action}</td>
                        <td>${details.state}</td>
                    </tr>`;
                    tableBody.innerHTML += row;
                });
            });
            function toggleChatbox() {
    let chatbox = document.getElementById('chatbox');
    let chatButton = document.querySelector('.chat-toggle-button');

    if (chatbox.style.display === 'none' || chatbox.style.display === '') {
        chatbox.style.display = 'flex';
        chatButton.style.display = 'none';
    } else {
        chatbox.style.display = 'none';
        chatButton.style.display = 'block';
    }
}

function sendMessage() {
    let userMessage = document.getElementById('userMessage').value.trim();
    if (userMessage === "") return;

    let chatboxBody = document.getElementById('chatbox-body');

    // Display user message
    let userMessageElem = `<div class="chat-message user-message">${userMessage}</div>`;
    chatboxBody.innerHTML += userMessageElem;
    chatboxBody.scrollTop = chatboxBody.scrollHeight;

    // Clear input field
    document.getElementById('userMessage').value = '';

    // Send message to Flask chatbot
    fetch('http://127.0.0.1:5000/chatbot', {  // Use full Flask API URL
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ message: userMessage })
    })
    .then(response => response.json())
    .then(data => {
        console.log("Bot Response:", data);
        let botMessageElem;
        if (data.response) {
            botMessageElem = `<div class="chat-message bot-message">${data.response}</div>`;
        } else {
            botMessageElem = `<div class="chat-message bot-message">Sorry, no response received.</div>`;
        }
        chatboxBody.innerHTML += botMessageElem;
        chatboxBody.scrollTop = chatboxBody.scrollHeight;
    })
    .catch(error => {
        console.error('Error:', error);
        let botMessageElem = `<div class="chat-message bot-message">Sorry, something went wrong. Please try again later.</div>`;
        chatboxBody.innerHTML += botMessageElem;
        chatboxBody.scrollTop = chatboxBody.scrollHeight;
    });
}

    </script>
</body>

</html>
