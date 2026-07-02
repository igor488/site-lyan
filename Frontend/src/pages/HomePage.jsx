import Hero from "../components/Home/Hero";
import Products from "../components/Home/Products";
import InfoCards from '../components/Home/InfoCards';
import WhyRowa from '../components/Home/WhyRowa';
import ReviewCTA from '../components/Home/ReviewCTA';
import Testimonials from '../components/Home/Testimonials';

export default function Home(){
  return (
    <>
      <Hero/>
      <Products/>
      <InfoCards/>
      <WhyRowa/>
      <ReviewCTA/>
      <Testimonials/>
    </>
  )
}