import { useState, useEffect } from 'react'
import './App.css'

import Header from "./components/Essentials/Header";
import Footer from './components/Essentials/Footer';

import Whatsapp from './components/Essentials/Whatsapp';

import Router from "./routes/Router";

function App() {
  const [scrolled, setScrolled] = useState(false);
  
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40);
    window.addEventListener("scroll", onScroll);
    return() => window.removeEventListener("scroll",onScroll);
  }, [])

  return (
    <>
      <Whatsapp/>
      <Header scrolled={scrolled} />
      
      <Router/>

      <Footer/>
    </>
  )
}

export default App
