import type { ImageMetadata } from "astro";
import halveKip from "../assets/menu-halve-kip.webp";
import veggieMenu from "../assets/menu-veggie.webp";
import kindermenu from "../assets/menu-kindermenu.webp";
import type { KipName } from "../components/Kip.astro";

/** Placeholder menu — replace names, descriptions, prices and photos here. */
export type MenuItem = {
    id: string;
    name: string;
    description: string;
    /** Use a real price like "€ 14,00" once known. */
    price: string;
    image: ImageMetadata;
    imageAlt: string;
    tag?: string;
    /** Child's drawing that peeks out from behind the card on hover. */
    peek: KipName;
};

export const MENU_ITEMS: MenuItem[] = [
    {
        id: "halve-kip",
        name: "Halve kip",
        description: "Een halve kip aan het spit, met verse kroketjes en appelmoes of saus.",
        price: "20 euro",
        image: halveKip,
        imageAlt: "Bord met een gebraden halve kip, frietjes, appelmoes en salade",
        tag: "De klassieker",
        peek: "bol",
    },
    {
        id: "kindermenu",
        name: "Kindermenu",
        description: "Kippenballetjes met kroketjes en appelmoes of saus, op maat van onze jongste smulpapen.",
        price: "15 euro",
        image: kindermenu,
        imageAlt: "Kinderbord met een kippenbout, frietjes, tomaatjes, komkommer en appelmoes",
        tag: "Voor de kleintjes",
        peek: "klein",
    },
    {
        id: "veggie-menu",
        name: "Veggie menu",
        description:
            "Veggieburger, met verse kroketjes en appelmoes of saus.",
        price: "18 euro",
        image: veggieMenu,
        imageAlt: "Hele gebraden kip in een pan met groenten, frietjes en salade",
        tag: "Vegetarisch",
        peek: "kleur",
    },
];
