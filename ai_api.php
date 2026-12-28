<?php
require_once __DIR__.'/config.php';require_login();header('Content-Type: application/json; charset=utf-8');
$body=json_decode(file_get_contents('php://input'),true);$question=trim($body['question']??'');
if($question===''){http_response_code(400);echo json_encode(['error'=>'Please enter a question.']);exit;}
if(GEMINI_API_KEY==='PASTE_YOUR_GEMINI_API_KEY_HERE'||GEMINI_API_KEY===''){echo json_encode(['answer'=>'AI setup is not complete yet. Add your Gemini API key in config.php. Meanwhile, I can help with household planning once AI is connected.']);exit;}
$url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode(GEMINI_MODEL).':generateContent?key='.urlencode(GEMINI_API_KEY);
$payload=['contents'=>[['parts'=>[['text'=>"You are HomeEase, a practical household organization assistant. Give concise, safe, actionable advice. Do not provide medical diagnosis or high-risk financial advice. User asks: ".$question]]]]];
$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_TIMEOUT=>30]);$response=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
$data=json_decode($response,true);$answer=$data['candidates'][0]['content']['parts'][0]['text']??null;
if($status>=200&&$status<300&&$answer){echo json_encode(['answer'=>$answer]);}else{http_response_code(502);echo json_encode(['error'=>'AI service returned an error. Check the API key, model setting and server internet connection.']);}
