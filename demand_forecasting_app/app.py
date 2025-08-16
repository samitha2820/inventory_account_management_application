from flask import Flask, jsonify, request
import pandas as pd
import pymysql
import numpy as np
import random
import re
import nltk
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import make_pipeline
from flask_cors import CORS
from flask import Flask, request, jsonify
from fuzzywuzzy import process

nltk.download('punkt')
nltk.download('stopwords')

app = Flask(__name__)
CORS(app)

# Database Configuration
db_config = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'inventory'
}

# Function to get a database connection

# Database connection
def get_db_connection():
    try:
        connection = pymysql.connect(**db_config, cursorclass=pymysql.cursors.DictCursor)
        return connection
    except pymysql.MySQLError as e:
        print(f"Database connection error: {e}")
        return None

responses = {
    "supplier": "We work with multiple steel suppliers, including SteelTech Ltd, Prime Metal Works, and Global Iron Traders.",
    "ranking": "Supplier rankings are based on on-time delivery, material quality, and pricing competitiveness.",
    "best supplier": "The top-ranked supplier currently is SteelPro Industries, with a 98% on-time delivery rate and a 4.8 material quality rating.",
    "delivery time": "Our suppliers typically deliver steel products within 5-10 business days, depending on order size and location.",
    "inventory": "Our inventory is updated in real time. You can check material availability in the Inventory section of your dashboard.",
    "stock": "Steel stock levels, including sheets, pipes, and bars, can be found in the Inventory section.",
    "order status": "You can track your steel order status in the 'Orders' section of your account.",
    "products": "We supply mild steel sheets, galvanized steel pipes, stainless steel bars, and more. Check the 'Products' section for details.",
    "payment methods": "We accept bank transfers, credit/debit cards, and online payment through secure gateways.",
    "support": "For any assistance, contact our customer support at support@steelims.com or call +1234567890.",
    
    # New Queries:
    "how to place an order": "To place an order, go to the 'Products' section, select the required steel materials, and click 'Add to Cart' before proceeding to checkout.",
    "minimum order quantity": "The minimum order quantity depends on the steel product type. Please check individual product details for requirements.",
    "bulk orders": "For bulk steel orders, contact our sales team at sales@steelims.com for special pricing and delivery arrangements.",
    "return policy": "Returns are accepted only for defective or incorrect materials within 7 days of delivery. Refer to the 'Returns' section for details.",
    "cancellation policy": "Orders can be canceled within 24 hours of placement. Once processed for shipping, cancellations are not possible.",
    "shipping cost": "Shipping costs vary based on order weight, volume, and delivery location. Charges will be calculated at checkout.",
    "delivery tracking": "After dispatch, a tracking link will be sent to your registered email to monitor your shipment.",
    "discounts and offers": "We offer bulk purchase discounts and seasonal promotions. Check the 'Offers' section for current deals.",
    "loyalty program": "Our loyalty program rewards regular buyers with discounts and exclusive deals.",
    "business partnerships": "We collaborate with construction firms and manufacturing units. Contact partnerships@steelims.com for inquiries.",
    "working hours": "Our customer support operates from 9 AM to 6 PM, Monday to Saturday.",
    "contact us": "For any assistance, call 9043530827 or email 23i466@psgtech.ac.in.",
}


@app.route('/chatbot', methods=['POST'])
def chatbot():
    user_input = request.json.get("message", "").lower()

    # Use fuzzy matching to find the best matching keyword
    best_match, confidence = process.extractOne(user_input, responses.keys())

    # If confidence is above 70%, return the response
    if confidence > 70:
        return jsonify({"response": responses[best_match]})
    
    # Default response if no close match is found
    return jsonify({"response": "I'm not sure how to answer that. Try asking about suppliers, stock, ranking, or orders!"})
# Supplier Efficiency Ranking Endpoint
@app.route('/supplier_ranking', methods=['GET'])
def supplier_ranking():
    try:
        connection = get_db_connection()
        cursor = connection.cursor()
        query = "SELECT name, on_time_delivery_rate, quality_rating FROM suppliers"
        cursor.execute(query)
        suppliers = cursor.fetchall()
        connection.close()

        if not suppliers:
            return jsonify({'error': 'No supplier data found'})

        ranked_suppliers = []
        for supplier in suppliers:
            efficiency_score = (supplier['on_time_delivery_rate'] * 0.6) + (supplier['quality_rating'] * 0.4)
            ranked_suppliers.append((supplier['name'], efficiency_score))

        ranked_suppliers.sort(key=lambda x: x[1], reverse=True)

        return jsonify({'ranked_suppliers': ranked_suppliers})
    except Exception as e:
        return jsonify({'error': str(e)})

#AI-Powered Reorder Suggestion (Using Past Sales)
@app.route('/reorder_suggestion', methods=['GET'])
def reorder_suggestion():
    try:
        connection = get_db_connection()
        cursor = connection.cursor()
        query = "SELECT item_name, past_sales FROM inventory"
        cursor.execute(query)
        inventory_data = cursor.fetchall()
        connection.close()

        if not inventory_data:
            return jsonify({'error': 'No inventory data found'})

        past_sales_data = {item['item_name']: int(item['past_sales']) for item in inventory_data}

        def predict_reorder_levels(past_sales):
            predicted_reorder = past_sales * 0.8  # 80% reorder threshold
            return round(max(0, predicted_reorder), 2)

        suggested_levels = {item: predict_reorder_levels(past_sales_data[item]) for item in past_sales_data}

        return jsonify({
            'past_sales': past_sales_data,
            'suggested_reorder_levels': suggested_levels
        })
    except Exception as e:
        return jsonify({'error': str(e)})

#Material Availability Tracking (Q-Learning)
@app.route('/material_availability', methods=['GET'])
def material_availability():
    try:
        connection = get_db_connection()
        cursor = connection.cursor()
        query = "SELECT item_name, stock_level, reorder_threshold FROM inventory"
        cursor.execute(query)
        inventory_data = cursor.fetchall()
        connection.close()

        q_table = {}
        for item in inventory_data:
            state = item['stock_level']
            action = 'Order More' if state < item['reorder_threshold'] else 'Hold'
            q_table[item['item_name']] = {'state': state, 'action': action}

        return jsonify({'q_learning_reorder': q_table})
    except Exception as e:
        return jsonify({'error': str(e)})

# Reorder Suggestions Table
@app.route('/reorder_suggestions_table', methods=['GET'])
def reorder_suggestions_table():
    try:
        connection = get_db_connection()
        cursor = connection.cursor()
        query = "SELECT item_name, stock_level, reorder_threshold FROM inventory"
        cursor.execute(query)
        inventory_data = cursor.fetchall()
        connection.close()

        reorder_data = []
        for item in inventory_data:
            reorder_needed = 'Yes' if item['stock_level'] < item['reorder_threshold'] else 'No'
            reorder_data.append({'item_name': item['item_name'], 'stock_level': item['stock_level'], 'reorder_needed': reorder_needed})

        return jsonify({'reorder_suggestions': reorder_data})
    except Exception as e:
        return jsonify({'error': str(e)})

# Pie Chart Data Endpoint
@app.route('/inventory_pie_chart', methods=['GET'])
def inventory_pie_chart():
    try:
        connection = get_db_connection()
        cursor = connection.cursor()
        query = "SELECT item_name, stock_level FROM inventory"
        cursor.execute(query)
        inventory_data = cursor.fetchall()
        connection.close()

        if not inventory_data:
            return jsonify({'error': 'No inventory data found'})

        pie_chart_data = {item['item_name']: item['stock_level'] for item in inventory_data}

        return jsonify({'pie_chart_data': pie_chart_data})
    except Exception as e:
        return jsonify({'error': str(e)})

#  Flask App Runner
if __name__ == "__main__":
    app.run(debug=True)
