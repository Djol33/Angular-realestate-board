import {City} from "../enum/city";

export interface FilterRealEstate {
    title:string,
    city:Array<City>,
    type:string
}
