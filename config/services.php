<?php
return ['tavily'=>['key'=>env('TAVILY_API_KEY')],'gemini'=>['key'=>env('GEMINI_API_KEY'),'model'=>env('GEMINI_MODEL','gemini-2.5-flash'),'research_model'=>env('GEMINI_RESEARCH_MODEL','gemini-2.5-flash'),'timeout'=>(int)env('AI_TIMEOUT',70)]];
