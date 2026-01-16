<script setup lang="ts">
import ChatBot from './components/ChatBot.vue'
</script>

<template>
  <div class="app">
    <header class="app-header">
      <h1>CRM Demo</h1>
      <p>Vue.js + Symfony MCP Integration</p>
    </header>

    <main class="app-main">
      <div class="info-card">
        <h2>Welcome to the CRM Assistant Demo</h2>
        <p>This demo showcases a chatbot connected to a Symfony MCP (Model Context Protocol) server via ChatGPT.</p>

        <h3>Available Features:</h3>
        <ul>
          <li><strong>Find Customer</strong> - Search by email, phone, or name</li>
          <li><strong>List Orders</strong> - View all orders for a customer</li>
          <li><strong>Get Invoices</strong> - Check invoice status and amounts</li>
          <li><strong>Product Notices</strong> - Find documentation for products</li>
          <li><strong>Create Incident</strong> - Open support tickets</li>
          <li><strong>Delivery Investigation</strong> - Track delivery status</li>
          <li><strong>Book Appointment</strong> - Schedule delivery appointments</li>
        </ul>

        <h3>Try these examples:</h3>
        <div class="examples">
          <code>"Find customer Jean Dupont"</code>
          <code>"Show orders for customer C001"</code>
          <code>"What are the invoices for Marie Martin?"</code>
          <code>"Find documentation for RTX 4070"</code>
          <code>"Check delivery status for order ORD002"</code>
          <code>"What delivery slots are available?"</code>
        </div>
      </div>
    </main>

    <ChatBot />
  </div>
</template>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
  background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
  min-height: 100vh;
}

#app {
  min-height: 100vh;
}

.app {
  min-height: 100vh;
  padding: 40px 20px;
}

.app-header {
  text-align: center;
  margin-bottom: 40px;
}

.app-header h1 {
  font-size: 2.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 8px;
}

.app-header p {
  color: #666;
  font-size: 1.1rem;
}

.app-main {
  max-width: 800px;
  margin: 0 auto;
}

.info-card {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.info-card h2 {
  color: #333;
  margin-bottom: 16px;
  font-size: 1.5rem;
}

.info-card p {
  color: #666;
  line-height: 1.6;
  margin-bottom: 24px;
}

.info-card h3 {
  color: #444;
  margin-bottom: 12px;
  font-size: 1.1rem;
}

.info-card ul {
  list-style: none;
  margin-bottom: 24px;
}

.info-card li {
  padding: 8px 0;
  color: #555;
  border-bottom: 1px solid #f0f0f0;
}

.info-card li:last-child {
  border-bottom: none;
}

.info-card li strong {
  color: #667eea;
}

.examples {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.examples code {
  background: linear-gradient(135deg, #667eea10 0%, #764ba210 100%);
  border: 1px solid #667eea30;
  padding: 12px 16px;
  border-radius: 8px;
  color: #667eea;
  font-size: 0.9rem;
}
</style>
