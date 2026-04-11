const express = require("express");
const cors = require("cors");
const path = require("path");

const fetch = require("node-fetch");

const app = express();
app.use(cors());

app.use(express.json());




app.use(express.static(path.join(__dirname, "public")));

const NEWS_API_KEY = "11e48386005d4f448b3f1a28a9dfe2b6";

// 🌍 COUNTRIES
const countryCoords = {
  India: [20,77],
  UAE: [24,54],
  Germany: [51,10],
  Singapore: [1.3,103.8],
  Japan: [36,138],
  USA: [37,-95],
  UK: [55,-3],
  France: [46,2],
  Brazil: [-10,-55],
  Australia: [-25,133]
};

// 🔍 NEWS API (FIXED + FALLBACK)
app.get("/topic", async (req,res)=>{
  const q = req.query.q;

  try{
    const url = `https://newsapi.org/v2/everything?q=${q}&pageSize=5&apiKey=${NEWS_API_KEY}`;
    const response = await fetch(url);
    const data = await response.json();

    if(data.status !== "ok"){
      console.log("NewsAPI Error:", data);
      return res.json({
        message:"News API blocked / limit reached. Showing fallback."
      });
    }

    if(!data.articles || data.articles.length === 0){
      return res.json({message:"No news found"});
    }

    return res.json(data.articles);

  }catch(err){
    console.log(err);
    return res.json({message:"Error fetching news"});
  }
});

// 📊 ANALYZE
app.get("/analyze",(req,res)=>{
  const {country} = req.query;

  const safeRatio = 70;
  const unsafeRatio = 30;

  let risk="Medium";
  if(unsafeRatio<20) risk="Low";
  if(unsafeRatio>40) risk="High";

  res.json({
    country,
    tradeSafe:"YES ✅",
    safeRatio,
    unsafeRatio,
    risk,
    transport:{air:30,sea:50,road:20},
    suggestion:`${country} → UAE → Germany`,
    aiReason:"Selected due to stable trade routes and lower geopolitical risk"
  });
});

// 🌍 ROUTES
app.get("/route",(req,res)=>{

  const routes = [
    {
      path:["India","UAE","Germany"],
      type:"Sea",
      distance:6500,
      days:18,
      risk:1
    },
    {
      path:["India","Singapore","Japan"],
      type:"Sea",
      distance:7000,
      days:20,
      risk:2
    },
    {
      path:["India","UK","USA"],
      type:"Air",
      distance:8000,
      days:10,
      risk:1
    },
    {
      path:["India","France","Germany"],
      type:"Road",
      distance:6000,
      days:25,
      risk:3
    }
  ];

  const bestRoute = routes.reduce((a,b)=> a.risk < b.risk ? a : b);

  const convert = (p)=>p.map(c=>countryCoords[c]);

  res.json({
    routes: routes.map(r=>({...r,coords:convert(r.path)})),
    bestRoute
  });
});
// ================== NEW AI ROUTES ==================

// Route for AI Risk Analysis
app.post('/api/analyze-risk', async (req, res) => {
  try {
    const { country, amount } = req.body;
    
    if (!country || !amount) {
      return res.status(400).json({ error: "Country and amount are required" });
    }

    const riskResult = await analyzeRisk(country, amount);
    
    res.json({ 
      success: true, 
      riskAnalysis: riskResult 
    });
  } catch (error) {
    console.error("Risk route error:", error);
    res.status(500).json({ error: "Something went wrong with risk analysis" });
  }
});

// Route for AI Self-Negotiation
app.post('/api/self-negotiate', async (req, res) => {
  try {
    const { country, amount, riskLevel } = req.body;
    
    if (!country || !amount || !riskLevel) {
      return res.status(400).json({ error: "Country, amount and riskLevel are required" });
    }

    const negotiationResult = await selfNegotiate(country, amount, riskLevel);
    
    res.json({ 
      success: true, 
      negotiation: negotiationResult 
    });
  } catch (error) {
    console.error("Negotiation route error:", error);
    res.status(500).json({ error: "Something went wrong with negotiation" });
  }
});

// ================== END OF NEW AI ROUTES ==================
app.listen(3000,()=>console.log("🚀 http://localhost:3000"));