export interface RealEstate {

    id: number;
  title: string;
  city: number;
  adress: string;
  typeObject: number;
  numberOfRooms: number;
  terrace: number;
  area: number;
  price: string;
  description: string;
  is_active: number;
  owner: number;
  city_name: string;
  zip: number;
  opstina: string;
  type_name: string;
  f_name: string;
  l_name: string;
  images?: Array<{id: number, location: string}>;
  email: string;
  is_owner?: boolean;
}
